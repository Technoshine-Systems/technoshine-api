# Technoshine API

PHP at MySQL na backend para sa services, employees, at website content. JSON ang format ng request at response. Ang gabay na ito ay para makatulong sa OJT na mag-setup, mag-test, at umunawa sa daloy ng API.

## 1. Mga kailangan

- XAMPP (PHP at MySQL) o katumbas na PHP 8.1+ na may `PDO MySQL`
- Postman para sa pag-test ng endpoints
- Bagong MySQL database na pinangalanang `technosh_data_ojt_sample` para sa sample dump

I-start ang **MySQL** sa XAMPP. Sa phpMyAdmin:

1. Gumawa ng bagong, hiwalay na database na `technosh_data_ojt_sample`. Huwag gamitin ang database na may existing data.
2. Piliin ito at i-import ang `technosh_data_ojt_sample.sql`. Nasa file ang schema at synthetic sample rows, kasama ang `audit_logs`; walang live data.

Sample admin login sa bagong database:

- Email: `ojt-admin@example.test` o `ojt-admin2@example.test`
- Password: `OjtDemo123!`

Demo credentials lang ang mga ito. Palitan ang password bago ilagay ang API online. Kung ang database mo ay naka-setup na at wala pa itong `audit_logs`, patakbuhin nang isang beses ang `migrations/002_create_audit_logs.sql` sa database na iyon; huwag i-import ang sample dump sa database na may existing tables.

## 2. Patakbuhin sa local computer

Buksan ang PowerShell sa project root. Itakda ang database at pinapayagang frontend origins bago simulan ang PHP server:

```powershell
$env:DB_NAME = "technosh_data_ojt_sample"
$env:DB_USER = "root"
$env:DB_PASSWORD = ""
$env:CORS_ALLOWED_ORIGINS = "http://localhost:5173,http://127.0.0.1:5173"
& "C:\xampp\php\php.exe" -S 127.0.0.1:8000 index.php
```

Kung may password ang MySQL `root`, ilagay ito sa `DB_PASSWORD`. Panatilihing bukas ang terminal habang ginagamit ang API. Ang `127.0.0.1` ay para sa local testing lamang; para magamit online, i-deploy ang PHP app at database sa hosting na may HTTPS, at itakda ang environment variables doon.

## 3. CORS: pagkonekta ng browser frontend

CORS ang pahintulot na kailangan ng browser kapag frontend at API ay nasa magkaibang origin. Ang origin ay protocol, hostname, at port; halimbawa `http://localhost:5173`. Hindi kasama ang path gaya ng `/login`.

- Default local origins: ports `3000`, `5173`, at `5500` para sa `localhost` at `127.0.0.1`.
- Para sa ibang local port, idagdag ito sa `CORS_ALLOWED_ORIGINS`, pinaghiwalay ng kuwit.
- Sa production, itakda ang variable sa eksaktong frontend origin, halimbawa `https://ojt-frontend.example.com`. Huwag gumamit ng `*` para sa protected API.
- Pinapayagan ng API ang `GET`, `POST`, `PUT`, `PATCH`, `DELETE`, at `OPTIONS`; pinapayagan din ang `Content-Type` at `Authorization` headers.
- `OPTIONS` preflight requests ay sinasagot bago ang authentication. Hindi kailangan ng CORS ang Postman; browser frontend lang ang nag-e-enforce nito.

Halimbawa ng browser request pagkatapos mag-login:

```javascript
const response = await fetch("https://api.example.com/api/employees", {
  headers: {
    Authorization: `Bearer ${token}`
  }
});
const result = await response.json();
```

Palitan ang `https://api.example.com` ng aktuwal na API domain. Huwag ilagay ang admin password o permanenteng token sa source code.

## 4. Login at token

Ang `POST /api/login` ang nagbe-verify ng email at password. Kapag tama, gumagawa ang backend ng random bearer token. Ipinapakita ito nang isang beses sa login response; ang `sessions` table ay hash lamang ng token ang sine-save.

Halimbawa ng login request:

```http
POST /api/login
Content-Type: application/json
```

```json
{
  "email": "ojt-admin@example.test",
  "password": "ilagay-ang-password"
}
```

Sa sample dump, ang dalawang OJT account ay gumagamit ng demo password na nakalista sa setup section. Para sa sarili mong account, gumawa ng `password_hash()` sa PHP at i-update ang `users.password_hash` sa database. Huwag ilagay ang password o hash sa Git.

Ipadala ang token sa bawat protected request:

```http
Authorization: Bearer <token>
```

Karaniwang valid ang token nang 12 oras; 30 araw kung `remember_me: true`. Ang `POST /api/logout` ay nagtatanggal ng session. Kapag walang token, invalid, o expired ang token, HTTP `401 Unauthorized` ang sagot.

## 5. Mga endpoint at database tables

Maliban sa `POST /api/login`, kailangan ng valid bearer token ang lahat ng endpoint. Ang `admin` at `editor` ay puwedeng gumamit ng CRUD endpoints; may dagdag na limitasyon ang internal/admin data sa ibaba.

| Database table | API path | Paraan | Access |
| --- | --- | --- | --- |
| `service_pages` | `/api/services` | GET, POST, PUT, PATCH, DELETE | Admin/editor |
| `employees` | `/api/employees` | GET, POST, PUT, PATCH, DELETE | Admin/editor |
| `content_sections` | `/api/content-sections` | GET, POST, PUT, PATCH, DELETE | Admin/editor |
| `gallery_images` | `/api/gallery-images` | GET, POST, PUT, PATCH, DELETE | Admin/editor |
| `service_images` | `/api/service-images` | GET, POST, PUT, PATCH, DELETE | Admin/editor |
| `social_reels` | `/api/social-reels` | GET, POST, PUT, PATCH, DELETE | Admin/editor |
| `users` | `/api/users` | GET lang | Admin; hindi kasama ang `password_hash` |
| `visitor_events` | `/api/visitor-events` | GET lang | Admin |
| `visitor_sessions` | `/api/visitor-sessions` | GET lang | Admin |
| `audit_logs` | `/api/audit-logs` | GET lang | Admin |
| `sessions` | Walang direktang API endpoint | Ginagamit lang ng login/authentication | Hindi inilalantad; naglalaman ng token hashes |

Para sa isang record, idagdag ang ID sa path, halimbawa `GET /api/gallery-images/gallery-1`. Ang `id` ng gallery images at social reels ay string na kailangang ipadala sa create request. Kailangang umiral muna ang service bago gumawa ng `service_image` na tumutukoy sa `service_slug` nito.

Ang `/` at `/api/` ay nangangailangan din ng token. Ang `GET` request ay walang JSON body. Para sa `POST`, `PUT`, at `PATCH`, magpadala ng JSON at `Content-Type: application/json`. Sa `DELETE`, gamitin ang ID sa URL. Kapag hindi admin ang token at admin-only ang resource, HTTP `403` ang sagot.

## 6. Activity logs

Ang `audit_logs` table ay nagtatala ng bawat matagumpay na `POST`, `PUT`, `PATCH`, at `DELETE` na dumaan sa CRUD API. Kasama sa bawat log ang `user_id` foreign key, aksyon (`created`, `updated`, o `deleted`), resource, record ID, at oras. Halimbawa, makikita kung sinong admin ang gumawa ng gallery image o nag-delete ng employee. Kapag pumalya ang pag-save ng log, ibinabalik din ang pagbabago sa record para hindi magkaroon ng hindi naka-log na pagbabago.

Admin lang ang makakabasa ng logs sa `GET /api/audit-logs` o `GET /api/audit-logs/{id}`. Ipinapakita ang email ng user, pero hindi isinasama ang password o token. Hanggang 200 pinakabagong log ang ibinabalik ng list endpoint. Mga pagbabago na ginawa direkta sa phpMyAdmin ay hindi naitatala; kailangan dumaan ang pagbabago sa API.

## 7. Paggamit sa Chrome nang walang Postman

Ang token ay ginagawa ng backend pagkatapos ng matagumpay na login; hindi kailangang gumawa ng random token sa browser. Para sa one-time local test, i-start ang API, buksan ang frontend website na pinapayagan ng CORS, pindutin ang **F12 → Console**, at patakbuhin ito:

```javascript
const apiBase = "http://127.0.0.1:8000";
const email = prompt("Account email");
const password = prompt("Account password");

const loginResponse = await fetch(`${apiBase}/api/login`, {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify({ email, password })
});
const loginResult = await loginResponse.json();

if (!loginResponse.ok) throw new Error(loginResult.error);
window.apiToken = loginResult.data.token;
console.log("Login successful. Token is available in window.apiToken for this tab.");
```

Pagkatapos, sa parehong Console tab, kunin ang employee data:

```javascript
const response = await fetch(`${apiBase}/api/employees`, {
  headers: { Authorization: `Bearer ${window.apiToken}` }
});
const result = await response.json();

if (!response.ok) throw new Error(result.error);
document.body.textContent = JSON.stringify(result.data, null, 2);
```

Papakita nito ang JSON sa kasalukuyang page para sa pansamantalang pag-check. Papalitan nito ang kasalukuyang laman ng page; huwag itong gamitin bilang permanenteng frontend UI. Para sa online API, palitan ang `apiBase` ng aktuwal na HTTPS API URL at tiyaking pinapayagan ng CORS ang origin ng website.

Para ipakita ang data sa mismong frontend UI, maglagay ng element sa HTML:

```html
<pre id="result"></pre>
```

Pagkatapos ng login, gamitin ang token sa frontend JavaScript at ilagay ang data sa element gamit ang `textContent`:

```javascript
const output = document.querySelector("#result");
output.textContent = JSON.stringify(result.data, null, 2);
```

Ang `window.apiToken` ay para lamang sa pansamantalang test sa tab na iyon. Sa production website, kunin ang token pagkatapos ng login at huwag i-hardcode o i-post ang password o token sa source code o chat.

## 8. Pagsubok sa Postman

1. Gumawa ng `POST http://127.0.0.1:8000/api/login`.
2. Sa **Body → raw → JSON**, ilagay ang login JSON sa itaas at pindutin ang **Send**.
3. Kopyahin ang `data.token` mula sa response.
4. Gumawa ng request gaya ng `GET http://127.0.0.1:8000/api/employees`.
5. Sa **Authorization**, piliin ang **Bearer Token** at ilagay ang token.

Success responses ay pretty-printed at may `description`, `status`, at `status_text`. Ang `401` responses ay may error message lamang. Ang Postman ay hindi nangangailangan ng CORS; kailangan pa rin nito ang tamang token.

## 9. Ano ang ginagawa ng mga folder

- `config/database.php` — kumokonekta sa MySQL gamit ang environment variables.
- `controllers/` — nag-aasikaso ng login at request para sa bawat resource.
- `models/` — nagbabasa at nagsusulat sa database gamit ang prepared statements.
- `middleware/AuthMiddleware.php` — nagva-validate ng bearer token at session.
- `routes/api.php` — nagmamapa ng URL at HTTP method sa controller.
- `index.php` — nag-aasikaso ng CORS, JSON request/response, at error handling.
- `migrations/` — SQL schema na wala sa kasalukuyang database dump.
- `uploads/` — nakahandang mga folder para sa files; wala pang file-upload endpoint.

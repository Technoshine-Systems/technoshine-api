# Technoshine API

PHP at MySQL na backend para sa services, employees, at website content. JSON ang format ng request at response. Ang gabay na ito ay para makatulong sa OJT na mag-setup, mag-test, at umunawa sa daloy ng API.

## 1. Mga kailangan

- XAMPP (PHP at MySQL) o katumbas na PHP 8.1+ na may `PDO MySQL`
- Postman para sa pag-test ng endpoints
- Bagong MySQL database na pinangalanang `technosh_data_ojt_sample` para sa sample dump

I-start ang **MySQL** sa XAMPP. Sa phpMyAdmin:

1. Gumawa ng bagong, hiwalay na database na `technosh_data_ojt_sample`. Huwag gamitin ang database na may existing data.
2. Piliin ito at i-import ang `technosh_data_ojt_sample.sql`. Nasa file ang schema at synthetic sample rows, kasama ang `audit_logs`; walang live data.

Sample logins sa bagong database:

- Admin email: `ojt-admin@example.test`
- Editor email: `ojt-editor@example.test`
- Password: `OjtDemo123!`

Demo credentials lang ang mga ito. Palitan ang password bago ilagay ang API online. Kung ginagamit mo na ang database at gusto mong magdagdag ng hiwalay na editor account, patakbuhin ang `migrations/004_add_demo_editor_user.sql` sa phpMyAdmin. Idinadagdag nito ang `ojt-editor@example.test` bilang editor at hindi nito binabago ang role ng kasalukuyang users. Kung wala pa ang `audit_logs`, patakbuhin din nang isang beses ang `migrations/002_create_audit_logs.sql`; huwag i-import ang sample dump sa database na may existing tables.

## 2. Patakbuhin sa local computer

Buksan ang PowerShell sa project root. Itakda ang database at pinapayagang frontend origins bago simulan ang PHP server:

```powershell
$env:DB_NAME = "technosh_data_ojt_sample"
$env:DB_USER = "root"
$env:DB_PASSWORD = ""
$env:CORS_ALLOWED_ORIGINS = "http://localhost:5173,http://127.0.0.1:5173,http://localhost:5174,http://127.0.0.1:5174"
& "C:\xampp\php\php.exe" -S 127.0.0.1:8000 index.php
```

Kung may password ang MySQL `root`, ilagay ito sa `DB_PASSWORD`. Panatilihing bukas ang terminal habang ginagamit ang API. Ang `127.0.0.1` ay para sa local testing lamang; para magamit online, i-deploy ang PHP app at database sa hosting na may HTTPS, at itakda ang environment variables doon.

## 3. CORS: pagkonekta ng browser frontend

CORS ang pahintulot na kailangan ng browser kapag frontend at API ay nasa magkaibang origin. Ang origin ay protocol, hostname, at port; halimbawa `http://localhost:5173`. Hindi kasama ang path gaya ng `/login`.

- Default local origins: ports `3000`, `5173`, `5174`, at `5500` para sa `localhost` at `127.0.0.1`.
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
  "password": "ilagay-ang-password",
  "remember_me": true
}
```

Sa sample dump, ang dalawang OJT account ay gumagamit ng demo password na nakalista sa setup section. Para sa sarili mong account, gumawa ng `password_hash()` sa PHP at i-update ang `users.password_hash` sa database. Huwag ilagay ang password o hash sa Git.

Ipadala ang token sa bawat protected request:

```http
Authorization: Bearer <token>
```

Karaniwang valid ang token nang 12 oras. Kapag `remember_me: true` ang login, permanenteng walang automatic expiry ang admin at superadmin token (`expires_at: null`); 30 araw naman ang editor token. Ang `POST /api/logout` ay nagtatanggal ng session at nagre-revoke ng token. Kapag walang token, invalid, o expired ang token, HTTP `401 Unauthorized` ang sagot. Ituring na password ang permanent admin token: huwag ibahagi, at mag-logout para bawiin ito.

Ang PHP administrator portal ay nasa `/administrator/login`. Ginagamit nito ang parehong `POST /api/login` at MySQL `users` table, kasama ang `administrator_portal: true`; superadmin lang ang maaaring mag-login sa portal. Ang `/administrator/dashboard` at `GET /api/dashboard` ay para rin lamang sa superadmin. Ipinapatupad ng API ang role check at nagbabalik ng `403` sa ibang roles. Gumamit ng account na may `role = 'superadmin'` sa aktuwal na database.

Kung mayroon nang database, patakbuhin nang isang beses ang `migrations/003_allow_non_expiring_admin_sessions.sql` bago mag-login gamit ang permanent admin session. Sa bagong sample database, nullable na ang `sessions.expires_at` sa sample SQL.

## 5. Mga endpoint at database tables

Kailangan ng valid bearer token ang lahat ng admin endpoint maliban sa `POST /api/login`. Ang `admin` at `editor` ay puwedeng gumamit ng CRUD endpoints; ang admin-only data ay para sa admin at superadmin. Ang administrator portal/dashboard ay para lamang sa superadmin. Para sa pampublikong website, gamitin lamang ang nakahiwalay at read-only na `/api/public/...` endpoints.

| Database table | API path | Paraan | Access |
| --- | --- | --- | --- |
| `service_pages` | `/api/services` | GET, POST, PUT, PATCH, DELETE | Admin/editor |
| `employees` | `/api/employees` | GET, POST, PUT, PATCH, DELETE | Admin/editor |
| `content_sections` | `/api/content-sections` | GET, POST, PUT, PATCH, DELETE | Admin/editor |
| `gallery_images` | `/api/gallery-images` | GET, POST, PUT, PATCH, DELETE | Admin/editor |
| `service_images` | `/api/service-images` | GET, POST, PUT, PATCH, DELETE | Admin/editor |
| `social_reels` | `/api/social-reels` | GET, POST, PUT, PATCH, DELETE | Admin/editor |
| `users` | `/api/users` | GET, POST | Admin; hindi kasama ang `password_hash` |
| `visitor_events` | `/api/visitor-events` | GET lang | Admin |
| `visitor_sessions` | `/api/visitor-sessions` | GET lang | Admin |
| `audit_logs` | `/api/audit-logs` | GET lang | Admin |
| `sessions` | Walang direktang API endpoint | Ginagamit lang ng login/authentication | Hindi inilalantad; naglalaman ng token hashes |

Mga pampublikong read-only endpoint na walang token:

| Data | API path | Filter / fields |
| --- | --- | --- |
| Services | `/api/public/services`, `/api/public/services/{slug}` | `slug`, `title`, `summary`, `hero_image_url` |
| Service images | `/api/public/service-images`, `/api/public/service-images/{id}` | Images na nakakabit sa service |
| Gallery | `/api/public/gallery-images`, `/api/public/gallery-images/{id}` | Published images lang |
| Social reels | `/api/public/social-reels` | Published reels lang |
| Org chart | `/api/public/employees`, `/api/public/employees/{employee_id}` | Active, non-deleted employees; walang address, emergency contact, o signature |

Gamitin ang public paths na ito sa public frontend; huwag gamitin ang admin CRUD paths o mag-embed ng admin token sa browser. Ang `content_sections` ay admin-protected pa rin dahil wala itong publishing flag na makapagsasabi kung aling sections ang ligtas ilantad sa publiko.

Para sa isang record, idagdag ang ID sa path, halimbawa `GET /api/gallery-images/gallery-1`. Ang `id` ng gallery images ay awtomatikong binubuo kapag hindi ipinadala; ang `id` ng social reels ay kailangan pa ring ipadala sa create request. Para magdagdag ng gallery image, magpadala sa `POST /api/gallery-images` ng `multipart/form-data` na may image file sa `image` at `title`; puwede ring magpadala ng `alt_text`, `is_featured`, at `is_published`. Awtomatikong ise-save ang file sa `uploads/gallery/`, bubuuin ang `image_url` at `id`, at itatakda ang susunod na `sort_order`; gamitin ang browser `FormData` at huwag itakda nang mano-mano ang `Content-Type`. Ang `location` at `is_hero` ay gagamit ng database defaults. Para palitan ang gallery image file, mag-`POST /api/gallery-images/{id}` gamit ang multipart fields na `image` at mga field na ia-update; kapag matagumpay ang update, tatanggalin ang lumang managed gallery file. Para sa employee photo upload, mag-`POST /api/employees` gamit ang `multipart/form-data`, ang employee fields at image file sa `image`; sine-save ito sa `uploads/employees/` at awtomatikong itinatakda ang `photo_url`. Sa pagpalit ng kasalukuyang photo, gamitin ang `POST /api/employees/{id}`. Para sa pagdagdag ng service image, magpadala ng `multipart/form-data` na may text field na `service_slug` at image file na `image` (JPEG, PNG, GIF, o WebP; hanggang 10 MB). Awtomatikong ise-save ang file sa `uploads/services/` at ang path nito ang ilalagay ng API sa `image_url`; huwag ipadala ang `image_url` sa create request. Awtomatiko ring itatakda ang `sort_order` sa susunod na numero para sa napiling service. Para palitan ang file ng existing service image, mag-`POST /api/service-images/{id}` gamit ang parehong multipart fields; kapag matagumpay ang database update, tatanggalin ng API ang lumang image file kung ito ay managed upload sa `uploads/services/`. Ise-serve ng `GET /uploads/{gallery|services|employees}/{filename}` ang uploaded image para ma-display ito ng public frontend.

Admin lamang ang maaaring gumawa ng user gamit ang `POST /api/users` at JSON na may `email`, `password`, at `role` (`admin` o `editor`). Ang `role` ay default na `editor` kapag hindi ipinadala. Dapat 12-72 bytes ang password at may lowercase, uppercase, numero, at special character. Naka-hash ang password bago i-save; hindi ito ibinabalik sa response. Itinatala rin ang paggawa ng account sa `audit_logs`.

Ang `/` at `/api/` ay nangangailangan din ng token. Ang `GET` request ay walang JSON body. Para sa `POST`, `PUT`, at `PATCH`, magpadala ng JSON at `Content-Type: application/json`, maliban sa `POST /api/gallery-images`, `POST /api/gallery-images/{id}`, `POST /api/service-images`, `POST /api/service-images/{id}`, `POST /api/employees` na may photo, at `POST /api/employees/{id}` na gumagamit ng `multipart/form-data`. Sa browser, gumamit ng `FormData` at huwag mano-manong itakda ang `Content-Type` para maisama ng browser ang boundary. Sa `DELETE`, gamitin ang ID sa URL. Kapag hindi admin ang token at admin-only ang resource, HTTP `403` ang sagot.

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

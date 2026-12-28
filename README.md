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

Kung mayroon nang database at gusto mong lumabas ang tunay na pangalan sa welcome message, patakbuhin nang isang beses ang `migrations/005_add_user_name.sql` sa phpMyAdmin. Pagkatapos, itakda ang pangalan ng superadmin:

```sql
UPDATE `users` SET `name` = 'Pangalan Mo' WHERE `role` = 'superadmin';
```

Kapag walang `name` ang account, email nito ang ginagamit bilang fallback sa welcome message at dashboard.

Para sa existing database na may `admin`, `editor` at `superadmin` lang sa `users.role`, patakbuhin ang [migrations/010_expand_user_roles.sql](migrations/010_expand_user_roles.sql) bago gumawa ng account gamit ang mga bagong role. Mananatili ang role ng bawat kasalukuyang user. Kasama na ang mga bagong role sa `technosh_data_ojt_clean_ojt_2026-12-27.sql`.

Kung mayroon nang database at gusto mong lumabas ang **API Requests** card sa dashboard Overview, patakbuhin nang isang beses ang `migrations/006_create_api_request_stats.sql` sa phpMyAdmin. Binibilang ng table na `api_request_stats` ang bawat matagumpay na API request ayon sa endpoint (halimbawa `/api/users`), hindi kasama ang `/api` root na session check at ang mga 4xx/5xx error. Kung wala pa ang table, gumagana pa rin ang dashboard pero 0 muna ang total at 0 ang lahat ng counts. Ipinapakita sa isang full-width card ang total requests at ang listahan ng lahat ng API endpoints kasama ang hit count ng bawat isa (0 kung hindi pa na-fetch).

Para naman makita ang **API Logs** page sa dashboard (bawat request na may status code at error message), patakbuhin din ang `migrations/007_create_api_request_logs.sql`. Ang `api_request_logs` table ay may 7 araw na retention, at ang mga error sa 4xx/5xx requests ay nakatala kasama ang mensahe. Kung wala pa ang table na ito, magpapakita ng malinaw na error message ang API Logs page kapag binuksan.

Para magamit ang **API Controls** page (block/unblock per endpoint ng Admin API at Public API, kasama ang custom message), patakbuhin nang isang beses ang `migrations/008_create_api_controls.sql` at pagkatapos ay ang `migrations/009_expand_api_controls.sql` sa phpMyAdmin. Ang 009 migration ay nagdadagdag ng `message` column at ng rows para sa lahat ng endpoint controls. Kung wala pa ang table o hindi pa na-apply ang 009, hindi naka-block ang API (gumagana pa rin ang lahat) at magpapakita ng malinaw na error message ang API Controls page kapag binuksan.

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

Karaniwang valid ang token nang 12 oras. Kapag `remember_me: true` ang login, permanenteng walang automatic expiry ang admin at superadmin token (`expires_at: null`); 30 araw naman para sa Editor, Product Manager, Product Encoder at Viewer. Ang `POST /api/logout` ay nagtatanggal ng **lahat** ng session ng account na iyon — kasama ang mga naka-log in sa ibang device — kaya agad na nagiging invalid ang lahat ng token nito. Para maging real-time ang logout sa ibang device, nag-che-check ang bukas na dashboard ng session tuwing 2 segundo (at agad kapag bumabalik ang tab) — kapag na-revoke na ang token, awtomatiko itong maglo-log out. Sa ibang tab ng parehong browser, instant ang logout gamit ang `storage` event. Kapag wala ang token, invalid, o expired ang token, HTTP `401 Unauthorized` ang sagot. Ituring na password ang permanent admin token: huwag ibahagi, at mag-logout para bawiin ito.

Super Admin lang ang makakapag-login sa PHP portal sa `/administrator/login`, na nagpapadala ng `administrator_portal: true`. Sa hiwalay na admin frontend, gamitin ang `POST /api/login` nang walang `administrator_portal` at basahin ang `data.user.role` para piliin ang mga button at page na ipapakita. Makakakuha ang lahat ng naka-login na user ng basic counts sa `GET /api/dashboard`. Admin at Super Admin lang ang may analytics, API usage at recent activity.

Kung mayroon nang database, patakbuhin nang isang beses ang `migrations/003_allow_non_expiring_admin_sessions.sql` bago mag-login gamit ang permanent admin session. Sa bagong sample database, nullable na ang `sessions.expires_at` sa sample SQL.

## 5. Mga endpoint at database tables

Kailangan ng bearer token sa protected endpoints. Ito ang mga pinapayagang action sa Services, Employees, Content Sections, Gallery Images, Service Images at Social Reels.

| Role | View | Add | Edit | Delete |
| --- | --- | --- | --- | --- |
| `superadmin`, `admin`, `editor` | ✓ | ✓ | ✓ | ✓ |
| `product_manager` | — | — | — | — |
| `product_encoder` | ✓ | ✓ | — | — |
| `viewer` | ✓ | — | — | — |

Pagdagdag ang `POST /api/{resource}`. Edit ang `PUT`, `PATCH` at `POST /api/{resource}/{id}` para sa pagpapalit ng larawan. Nagbabalik ang API ng `403` kapag kulang ang permission. Kasama sa view ng Employees ang buong protected record, gaya ng address at emergency contact. Para sa pampublikong website, gamitin ang hiwalay na `/api/public/...` endpoints.

| Database table | API path | Paraan | Access |
| --- | --- | --- | --- |
| `service_pages` | `/api/services` | GET, POST, PUT, PATCH, DELETE | Ayon sa role sa itaas |
| `employees` | `/api/employees` | GET, POST, PUT, PATCH, DELETE | Ayon sa role sa itaas |
| `content_sections` | `/api/content-sections` | GET, POST, PUT, PATCH, DELETE | Ayon sa role sa itaas |
| `gallery_images` | `/api/gallery-images` | GET, POST, PUT, PATCH, DELETE | Ayon sa role sa itaas |
| `service_images` | `/api/service-images` | GET, POST, PUT, PATCH, DELETE | Ayon sa role sa itaas |
| `social_reels` | `/api/social-reels` | GET, POST, PUT, PATCH, DELETE | Ayon sa role sa itaas |
| `users` | `/api/users` | GET, POST | Admin at Super Admin |
| `visitor_events` | `/api/visitor-events` | GET lang | Admin at Super Admin |
| `visitor_sessions` | `/api/visitor-sessions` | GET lang | Admin at Super Admin |
| `audit_logs` | `/api/audit-logs` | GET lang | Admin at Super Admin |
| `api_request_logs` | `/api/api-logs` | GET lang (`?errors=1` para errors lang) | Admin at Super Admin |
| `api_controls` | `/api/system-controls` | GET, POST/PUT/PATCH (`key` + `blocked`/`message`, o legacy na `admin_blocked`/`public_blocked`) | Superadmin |
| `sessions` | Walang direktang API endpoint | Ginagamit lang ng login/authentication | Hindi inilalantad; naglalaman ng token hashes |

### Products

Makikita ng Super Admin ang mga product table sa **Products** ng sidebar. GET lang ang pinapayagan sa kanya sa mga endpoint na ito. Product Manager lang ang puwedeng magdagdag at mag-edit ng produkto.

Ang `GET /api/me` ay para sa kasalukuyang account. Gamitin ito bago ibalik ang saved session. Sa Product Manager, tanging ang sumusunod na product endpoints ang puwede bukod sa sariling session at logout. Magbabalik ng 403 ang dashboard at ibang protected resources.

| Endpoint | Record key |
| --- | --- |
| `/api/product-catalog` (GET lang) | `variant_slug` |
| `/api/product-categories` | `category_slug` |
| `/api/product-items` | `product_code` |
| `/api/product-guides` | `product_code` |
| `/api/product-variants` | `slug` |
| `/api/product-price` | `variant_slug` |

Gamitin ang GET sa listahan o isang record, POST sa listahan at PUT/PATCH sa `/{key}`. Bawal ang DELETE at pagbabago ng primary key. Kailangan ang product schema ng `technoshine-products`. Patakbuhin ang `php tests/product_workspace.php` para sa hiwalay na SQLite test.

Mga pampublikong endpoint na walang token:

| Data | API path | Filter / fields |
| --- | --- | --- |
| Services | `/api/public/services`, `/api/public/services/{slug}` | `slug`, `title`, `summary`, `hero_image_url` |
| Service images | `/api/public/service-images`, `/api/public/service-images/{id}` | Images na nakakabit sa service |
| Gallery | `/api/public/gallery-images`, `/api/public/gallery-images/{id}` | Published images lang |
| Social reels | `/api/public/social-reels` | Published reels lang |
| Org chart | `/api/public/employees`, `/api/public/employees/{employee_id}` | Active, non-deleted employees; walang address, emergency contact, o signature |
| Visitor tracking | `POST /api/public/visitor-events` | JSON: `visitor_id`, `visit_id`, `event_type` (`page_view` o `heartbeat`), `path`; nagu-upsert sa `visitor_sessions` at nagdadagdag sa `visitor_events` |

Gamitin ang public paths na ito sa public frontend; huwag gamitin ang admin CRUD paths o mag-embed ng admin token sa browser. Ang `content_sections` ay admin-protected pa rin dahil wala itong publishing flag na makapagsasabi kung aling sections ang ligtas ilantad sa publiko. Ang `POST /api/public/visitor-events` ay ginagamit ng public frontend para tumaas ang Visitor Events at Visitor Sessions counts sa admin dashboard; naka-block din ito kapag naka-block ang master `public` API control.

Para sa isang record, idagdag ang ID sa path, halimbawa `GET /api/gallery-images/gallery-1`. Ang `id` ng gallery images ay awtomatikong binubuo kapag hindi ipinadala; ang `id` ng social reels ay kailangan pa ring ipadala sa create request. Para magdagdag ng gallery image, magpadala sa `POST /api/gallery-images` ng `multipart/form-data` na may image file sa `image` at `title`; puwede ring magpadala ng `alt_text`, `is_featured`, at `is_published`. Awtomatikong ise-save ang file sa `uploads/gallery/`, bubuuin ang `image_url` at `id`, at itatakda ang susunod na `sort_order`; gamitin ang browser `FormData` at huwag itakda nang mano-mano ang `Content-Type`. Ang `location` at `is_hero` ay gagamit ng database defaults. Para palitan ang gallery image file, mag-`POST /api/gallery-images/{id}` gamit ang multipart fields na `image` at mga field na ia-update; kapag matagumpay ang update, tatanggalin ang lumang managed gallery file. Para sa employee photo upload, mag-`POST /api/employees` gamit ang `multipart/form-data`, ang employee fields at image file sa `image`; sine-save ito sa `uploads/employees/` at awtomatikong itinatakda ang `photo_url`. Sa pagpalit ng kasalukuyang photo, gamitin ang `POST /api/employees/{id}`. Para sa pagdagdag ng service image, magpadala ng `multipart/form-data` na may text field na `service_slug` at image file na `image` (JPEG, PNG, GIF, o WebP; hanggang 10 MB). Awtomatikong ise-save ang file sa `uploads/services/` at ang path nito ang ilalagay ng API sa `image_url`; huwag ipadala ang `image_url` sa create request. Awtomatiko ring itatakda ang `sort_order` sa susunod na numero para sa napiling service. Para palitan ang file ng existing service image, mag-`POST /api/service-images/{id}` gamit ang parehong multipart fields; kapag matagumpay ang database update, tatanggalin ng API ang lumang image file kung ito ay managed upload sa `uploads/services/`. Ise-serve ng `GET /uploads/{gallery|services|employees}/{filename}` ang uploaded image para ma-display ito ng public frontend.

### Pagdagdag ng user

Sa PHP portal, pumunta sa **Users → + Add User**. Pumili ng role, ilagay ang email at password, ulitin ang password at pindutin ang **Create User**. Opsyonal ang pangalan. Makikita agad sa listahan ang bagong account.

Puwedeng mag-`POST /api/users` ang Admin at Super Admin gamit ang JSON na may `email`, `password`, opsyonal na `name` (hanggang 120 characters) at `role`. Piliin ang `admin`, `editor`, `product_manager`, `product_encoder` o `viewer`. Kapag walang ipinadalang role, `editor` ang default ng API. Hindi puwedeng gumawa ng `superadmin` dito.

Kailangan ng 12–72 bytes na password na may lowercase, uppercase, numero at special character. Naka-hash ang password at hindi ibinabalik sa response. Itinatala ang matagumpay na paggawa ng account sa `audit_logs`. Kapag gamit na ang email, `409` ang sagot.

Ang `/` at `/api/` ay nangangailangan din ng token. Ang `GET` request ay walang JSON body. Para sa `POST`, `PUT`, at `PATCH`, magpadala ng JSON at `Content-Type: application/json`, maliban sa `POST /api/gallery-images`, `POST /api/gallery-images/{id}`, `POST /api/service-images`, `POST /api/service-images/{id}`, `POST /api/employees` na may photo, at `POST /api/employees/{id}` na gumagamit ng `multipart/form-data`. Sa browser, gumamit ng `FormData` at huwag mano-manong itakda ang `Content-Type` para maisama ng browser ang boundary. Sa `DELETE`, gamitin ang ID sa URL. Kapag hindi admin ang token at admin-only ang resource, HTTP `403` ang sagot.

## 6. Activity logs

Ang `audit_logs` table ay nagtatala ng bawat matagumpay na `POST`, `PUT`, `PATCH`, at `DELETE` na dumaan sa CRUD API. Kasama sa bawat log ang `user_id` foreign key, aksyon (`created`, `updated`, o `deleted`), resource, record ID, at oras. Halimbawa, makikita kung sinong admin ang gumawa ng gallery image o nag-delete ng employee. Kapag pumalya ang pag-save ng log, ibinabalik din ang pagbabago sa record para hindi magkaroon ng hindi naka-log na pagbabago.

Admin lang ang makakabasa ng logs sa `GET /api/audit-logs` o `GET /api/audit-logs/{id}`. Ipinapakita ang email ng user, pero hindi isinasama ang password o token. Hanggang 200 pinakabagong log ang ibinabalik ng list endpoint. Mga pagbabago na ginawa direkta sa phpMyAdmin ay hindi naitatala; kailangan dumaan ang pagbabago sa API.

Hiwalay sa activity logs, may **API Logs** page rin sa administrator dashboard (`GET /api/api-logs`, admin-only) na nagpapakita ng hanggang 200 pinakabagong API requests: oras, status code (200/4xx/5xx na may kulay), HTTP method, normalized endpoint, aktuwal na path, at error message para sa mga failed request. Puwedeng i-check ang **Errors only** filter para 4xx/5xx lang ang ipakita, at may **View API logs** button sa API Requests card sa Overview. Hindi na-log ang `/api` root session check kapag successful para hindi mapuno ang logs ng heartbeat; ang mga error sa root at lahat ng ibang `/api/...` requests ay nakatala. Awtomatikong binubura ang logs na mas luma sa 7 araw.

May **Delete** button ang bawat row ng Services, Content Sections, Employees, Gallery Images, Service Images, at Social Reels sa dashboard. Magpapakita muna ng confirmation bago magpadala ng `DELETE /api/{resource}/{id}`, at pagkatapos ng matagumpay na delete ay awtomatikong nagre-refresh ang table. Puwedeng magdagdag at tumingin ng Users. Read-only ang Audit Logs at API Logs.

## 7. API Controls (block at unblock per endpoint + custom message)

Sa **API Controls** page ng administrator dashboard (`/administrator/dashboard/api-controls`, superadmin only), may dalawang section — **Admin API** at **Public API (Frontend / Website)** — at may hiwalay na card at switch ang bawat endpoint:

- **Admin API**
  - **All Admin API** (`admin`) — master switch para sa lahat ng protected `/api/*` endpoints (CRUD resources, `/api/dashboard`, `/api/users`, `/api/audit-logs`, `/api/api-logs`, at `/api` root). Exempt sa master switch ang `/api/login`, `/api/logout`, at `/api/system-controls`.
  - **Login** (`admin:login`, `/api/login`) — kapag naka-block, `503` ang sagot sa login ng lahat ng role maliban sa Super Admin, na puwede pa ring mag-login para alisin ang block.
  - **Dashboard** (`admin:dashboard`, `/api/dashboard`) at bawat resource: **Services** (`/api/services`), **Content Sections**, **Employees**, **Gallery Images**, **Service Images**, **Social Reels**, **Visitor Events**, **Visitor Sessions**, **Users**, **Audit Logs**, at **API Logs**.
- **Public API (Frontend / Website)**
  - **All Public API** (`public`) — master switch para sa lahat ng `/api/public/*` endpoints na ginagamit ng public website.
  - Per-endpoint switches: **Public Services** (`/api/public/services`), **Public Service Images**, **Public Gallery Images**, **Public Social Reels**, at **Public Employees**.

Kapag naka-block ang isang endpoint, `503 Service Unavailable` lang sa endpoint na iyon ang ibinabalik; gumagana pa rin ang ibang endpoints. `/api/logout` at `/api/system-controls` ay laging bukas para hindi ka ma-lock out at kaya mong mag-unblock. Kapag naka-block ang master switch ng side, lahat ng endpoint sa side na iyon ay naka-block (kahit hindi naka-block ang individual card nila, at makikita ang **Blocked by master** badge); puwede pa ring mag-unblock ng master at gumagana pa rin ang individual switches. Hindi naka-block ang Login kapag master Admin API lang ang naka-block — gamitin ang **Login** card para i-block ito nang hiwalay.

**Custom message para sa users at visitors:** bawat card ay may **Custom message** textarea (hanggang 500 characters) at **Save message** button. Ang message sa master card ay nagiging default message ng lahat ng endpoints sa side na iyon kapag walang sariling message ang endpoint. Kapag naka-block ang public endpoint:

- Kapag browser ang bumubukas ng URL (`Accept: text/html`), **maintenance page** (`views/maintenance.php`) ang lumalabas na may custom message (o default paragraph kung walang custom message), `503 Service Unavailable` status, `Retry-After: 300` header, "Under Maintenance" badge, "Try again" button, at auto-refresh bawat 60 segundo.
- Kapag API/frontend fetch (JSON) ang request, `503 Service Unavailable` ang sagot na may `error` at `description` na naglalaman ng custom message, kasama ang `"maintenance": true` at `"control"` (halimbawa `"public:services"`) para madetect ito ng frontend at makapagpakita ng sariling maintenance screen gamit ang parehong message.

Para sa admin endpoints, `503` JSON ang sagot na may custom o default message, kasama ang `"blocked": true` at `"control"` key.

Ang lahat ng estado at message ay nakasave sa `api_controls` table (`control_key`, `is_blocked`, `message`), kaya mananatili kahit i-restart ang server o mag-logout. Superadmin lang ang puwedeng magbasa at magbago sa `GET`/`POST`/`PUT`/`PATCH` `/api/system-controls`. Mga halimbawa ng body:

```json
{"key": "public:services", "blocked": true, "message": "Services page is under maintenance. Please check back soon."}
{"key": "public:services", "message": "Updated maintenance message."}
{"key": "public:services", "blocked": false}
{"admin_blocked": true}
```

Sina-support pa rin ang legacy na `{"admin_blocked": true}` at `{"public_blocked": false}` para sa master switches. Kapag pinindot ang **Block** o **Unblock**, may custom confirmation modal muna na may **No** at **Confirm** button (red ang Confirm kapag block, green kapag unblock; puwedeng isara gamit ang No, Escape, o pag-click sa labas ng modal). Ang bawat naka-block na request ay nakatala sa API Logs bilang `503` kasama ang custom message.

**Frontend note:** kung hiwalay ang frontend project, i-handle ang `503` na may `maintenance: true` bilang intentional maintenance state (hindi network error o empty data) at ipakita ang `error`/`description` message sa maintenance UI. Puwedeng iba-iba ang naka-block na endpoint, kaya i-check ang `503` sa bawat request; makikita rin sa `technoshine-frontend-api-integration.txt` ang integration instructions.

## 8. Paggamit sa Chrome nang walang Postman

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

## 9. Pagsubok sa Postman

Para sa automated tests ng user creation, login at permissions, patakbuhin ang `php tests/user_roles.php` mula sa project root. Kailangan nito ng PDO SQLite at gumagamit lang ito ng in-memory database.

1. Gumawa ng `POST http://127.0.0.1:8000/api/login`.
2. Sa **Body → raw → JSON**, ilagay ang login JSON sa itaas at pindutin ang **Send**.
3. Kopyahin ang `data.token` mula sa response.
4. Gumawa ng request gaya ng `GET http://127.0.0.1:8000/api/employees`.
5. Sa **Authorization**, piliin ang **Bearer Token** at ilagay ang token.

Success responses ay pretty-printed at may `description`, `status`, at `status_text`. Ang `401` responses ay may error message lamang. Ang Postman ay hindi nangangailangan ng CORS; kailangan pa rin nito ang tamang token.

Kapag browser ang direktang bumubukas ng URL at may 4xx client error (halimbawa `404`, `405`, `401`, `403`), HTML error page ang ipinapakita na may code, mensahe, HTTP method, requested URL, oras, at hint kung ano ang dapat i-check. Sakop ng `helpers/HttpErrorPages.php` ang lahat ng standard na 4xx status codes (400–451). Ang API clients na nagpapadala ng `Accept: application/json` ay JSON error pa rin ang natatanggap, kaya hindi nasisira ang frontend integration.

## 10. Ano ang ginagawa ng mga folder

- `config/database.php` — kumokonekta sa MySQL gamit ang environment variables.
- `controllers/` — nag-aasikaso ng login at request para sa bawat resource.
- `models/` — nagbabasa at nagsusulat sa database gamit ang prepared statements.
- `middleware/AuthMiddleware.php` — nagva-validate ng bearer token, session at permissions sa content.
- `routes/api.php` — nagmamapa ng URL at HTTP method sa controller.
- `index.php` — nag-aasikaso ng CORS, JSON request/response, at error handling.
- `helpers/HttpErrorPages.php` — kumpletong listahan ng 4xx client error titles, descriptions, at hints; dito rin nagre-render ng HTML error page.
- `helpers/ApiUsageTracker.php` — binibilang ang API requests per endpoint (`api_request_stats`) at nagtatala ng request/error logs (`api_request_logs`).
- `helpers/ApiAccessControl.php` — nagbabasa at nagsusulat ng per-endpoint block/unblock flags at custom messages ng Admin API at Public API sa `api_controls` table.
- `helpers/MaintenancePage.php` — nagre-render ng `views/maintenance.php` na may custom maintenance message, `503` status, at `Retry-After` header kapag naka-block ang public endpoint at browser ang nag-request.
- `views/administrator.php` — login at dashboard ng administrator portal.
- `views/error.php` — HTML error page para sa 4xx errors kapag browser ang nag-request.
- `views/maintenance.php` — HTML maintenance page na ipinapakita sa browser kapag naka-block ang isang public endpoint, kasama ang custom message na itinakda ng superadmin.
- `migrations/` — SQL schema na wala sa kasalukuyang database dump.
- `uploads/` — nakahandang mga folder para sa files; wala pang file-upload endpoint.

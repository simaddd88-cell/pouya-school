# فهرست API (تولیدشده از Router)

همه مسیرها زیر `/api` هستند. پاسخ: `{ok:true,data}` یا `{ok:false,error:{code,message,fields}}`. درخواست‌های غیر GET نیاز به هدر `X-CSRF-Token` دارند (از `GET /auth/csrf`).

| متد | مسیر | دسترسی |
|---|---|---|
| GET | `/auth/csrf` | عمومی |
| POST | `/auth/login` | عمومی |
| POST | `/auth/logout` | کاربر واردشده |
| GET | `/auth/me` | کاربر واردشده |
| POST | `/auth/change-password` | کاربر واردشده |
| GET | `/notifications` | کاربر واردشده |
| GET | `/notifications/unread-count` | کاربر واردشده |
| POST | `/notifications/read-all` | کاربر واردشده |
| POST | `/notifications/{id}/read` | کاربر واردشده |
| GET | `/permissions/catalog` | مجوز: permissions.manage |
| GET | `/users` | مجوز: users.manage |
| POST | `/users` | مجوز: users.manage |
| GET | `/users/{id}` | مجوز: users.manage |
| PATCH | `/users/{id}` | مجوز: users.manage |
| POST | `/users/{id}/active` | مجوز: users.manage |
| POST | `/users/{id}/reset-password` | مجوز: users.manage |
| GET | `/users/{id}/permissions` | مجوز: permissions.manage |
| PUT | `/users/{id}/permissions` | مجوز: permissions.manage |
| GET | `/settings` | مجوز: settings.manage |
| PUT | `/settings` | مجوز: settings.manage |
| GET | `/audit-log` | مجوز: audit.view |
| GET | `/sms-log` | یکی از: settings.manage, attendance.view |
| POST | `/sms/process` | مجوز: settings.manage |
| POST | `/system/backup` | مجوز: settings.manage |
| GET | `/academic-years` | نقش: admin, deputy, teacher |
| POST | `/academic-years` | مجوز: academic.manage |
| POST | `/academic-years/{id}/set-current` | مجوز: academic.manage |
| GET | `/classes` | یکی از: students.view, teachers.view, attendance.view, exams.view, homework.view, reports.view |
| GET | `/classes/{id}` | یکی از: students.view, teachers.view, attendance.view, exams.view, homework.view, reports.view |
| GET | `/subjects` | نقش: admin, deputy, teacher |
| POST | `/subjects` | مجوز: academic.manage |
| PATCH | `/subjects/{id}` | مجوز: academic.manage |
| POST | `/promotions/preview` | مجوز: academic.manage |
| POST | `/promotions/run` | مجوز: academic.manage |
| GET | `/students` | مجوز: students.view |
| POST | `/students` | مجوز: students.manage |
| GET | `/students/{id}` | نقش: admin, deputy, teacher, parent |
| PATCH | `/students/{id}` | مجوز: students.manage |
| PUT | `/students/{id}/guardians` | مجوز: students.manage |
| POST | `/students/{id}/move-class` | مجوز: students.manage |
| POST | `/students/{id}/status` | مجوز: students.manage |
| GET | `/students/{id}/history` | نقش: admin, deputy, teacher, parent |
| GET | `/students/{id}/progress` | نقش: admin, deputy, teacher (با بررسی دسترسی به دانش‌آموز) |
| GET | `/classes/{id}/progress` | نقش: admin, deputy (students.view), teacher (کلاس خودش) |
| GET | `/teacher/me` | نقش: teacher (کلاس‌ها و وضعیت آزمون‌های خودش) |
| GET | `/families` | مجوز: families.manage |
| POST | `/families` | مجوز: families.manage |
| GET | `/families/{id}` | مجوز: families.manage |
| PATCH | `/families/{id}` | مجوز: families.manage |
| POST | `/families/{id}/active` | مجوز: families.manage |
| POST | `/families/{id}/reset-password` | مجوز: families.manage |
| POST | `/families/{id}/students` | مجوز: families.manage |
| DELETE | `/families/{id}/students/{student_id}` | مجوز: families.manage |
| POST | `/parent/link-requests` | نقش: parent |
| GET | `/parent/link-requests` | نقش: parent |
| GET | `/link-requests` | مجوز: families.manage |
| POST | `/link-requests/{id}/review` | مجوز: families.manage |
| GET | `/teachers` | مجوز: teachers.view |
| POST | `/teachers` | مجوز: teachers.manage |
| GET | `/teachers/{id}` | مجوز: teachers.view |
| PATCH | `/teachers/{id}` | مجوز: teachers.manage |
| POST | `/teachers/{id}/active` | مجوز: teachers.manage |
| POST | `/teachers/{id}/reset-password` | مجوز: teachers.manage |
| PUT | `/teachers/{id}/subjects` | مجوز: teachers.manage |
| GET | `/teachers/{id}/activity` | مجوز: teachers.view |
| GET | `/teacher-assignments` | مجوز: teachers.view |
| POST | `/teacher-assignments` | مجوز: teachers.manage |
| DELETE | `/teacher-assignments/{id}` | مجوز: teachers.manage |
| GET | `/attendance` | کاربر واردشده |
| POST | `/attendance/bulk` | کاربر واردشده |
| GET | `/attendance/student/{id}` | نقش: admin, deputy, teacher |
| GET | `/attendance/report` | یکی از: attendance.view, reports.view |
| POST | `/parent/absence-requests` | نقش: parent |
| GET | `/parent/absence-requests` | نقش: parent |
| GET | `/absence-requests` | مجوز: absence.review |
| POST | `/absence-requests/{id}/review` | مجوز: absence.review |
| GET | `/exams` | نقش: admin, deputy, teacher |
| POST | `/exams` | نقش: teacher |
| GET | `/exams/{id}` | نقش: admin, deputy, teacher |
| PATCH | `/exams/{id}` | نقش: teacher |
| DELETE | `/exams/{id}` | نقش: teacher |
| PUT | `/exams/{id}/scores` | نقش: teacher |
| POST | `/exams/{id}/submit` | نقش: teacher |
| POST | `/exams/{id}/review` | مجوز: exams.review |
| POST | `/exams/{id}/correct` | مجوز: exams.review |
| GET | `/exams/{id}/history` | نقش: admin, deputy, teacher |
| GET | `/report-cards/{student_id}` | نقش: admin, deputy, parent |
| POST | `/homework` | نقش: teacher |
| GET | `/homework` | نقش: admin, deputy, teacher |
| PATCH | `/homework/{id}` | نقش: teacher |
| GET | `/parent/children` | نقش: parent |
| GET | `/parent/children/{id}` | نقش: parent |
| GET | `/parent/children/{id}/attendance` | نقش: parent |
| GET | `/parent/children/{id}/exams` | نقش: parent |
| GET | `/parent/children/{id}/progress` | نقش: parent |
| GET | `/parent/children/{id}/homework` | نقش: parent |
| GET | `/parent/dashboard` | نقش: parent |
| GET | `/announcements/manage` | مجوز: announcements.manage |
| POST | `/announcements` | مجوز: announcements.manage |
| PATCH | `/announcements/{id}` | مجوز: announcements.manage |
| POST | `/announcements/{id}/publish` | مجوز: announcements.manage |
| POST | `/announcements/{id}/archive` | مجوز: announcements.manage |
| DELETE | `/announcements/{id}` | مجوز: announcements.manage |
| POST | `/announcements/{id}/cover` | مجوز: announcements.manage |
| GET | `/announcements` | کاربر واردشده |
| GET | `/announcements/{id}` | کاربر واردشده |
| GET | `/public/news` | عمومی |
| GET | `/public/news-archive` | عمومی |
| GET | `/public/news/{slug}` | عمومی |
| GET | `/events/manage` | مجوز: events.manage |
| POST | `/events` | مجوز: events.manage |
| PATCH | `/events/{id}` | مجوز: events.manage |
| POST | `/events/{id}/publish` | مجوز: events.manage |
| POST | `/events/{id}/cancel` | مجوز: events.manage |
| DELETE | `/events/{id}` | مجوز: events.manage |
| GET | `/events/{id}/consents` | مجوز: events.manage |
| GET | `/events` | کاربر واردشده |
| POST | `/parent/events/{id}/consent` | نقش: parent |
| GET | `/public/events` | عمومی |
| GET | `/finance/tuition` | مجوز: finance.view |
| PUT | `/finance/tuition` | مجوز: finance.manage |
| PUT | `/finance/discounts` | مجوز: finance.manage |
| DELETE | `/finance/discounts/{student_id}` | مجوز: finance.manage |
| GET | `/finance/students/{id}` | مجوز: finance.view |
| POST | `/finance/payments` | مجوز: finance.manage |
| GET | `/finance/payments` | مجوز: finance.view |
| POST | `/finance/payments/{id}/review` | مجوز: finance.manage |
| POST | `/finance/payments/{id}/receipt` | مجوز: finance.manage |
| GET | `/files/receipt/{id}` | نقش: admin, deputy, parent |
| GET | `/parent/children/{id}/finance` | نقش: parent |
| POST | `/parent/payments` | نقش: parent |
| GET | `/finance/report` | مجوز: finance.view |
| GET | `/finance/debtors` | مجوز: finance.view |
| GET | `/public/prereg/options` | عمومی |
| POST | `/public/prereg` | عمومی |
| POST | `/public/prereg/status` | عمومی |
| GET | `/preregistrations` | مجوز: prereg.view |
| GET | `/preregistrations/{id}` | مجوز: prereg.view |
| POST | `/preregistrations/{id}/status` | مجوز: prereg.manage |
| POST | `/preregistrations/{id}/note` | مجوز: prereg.manage |
| POST | `/preregistrations/{id}/documents/{doc_id}/review` | مجوز: prereg.manage |
| GET | `/files/prereg-document/{id}` | مجوز: prereg.view |
| POST | `/preregistrations/{id}/convert` | مجوز: students.manage |
| GET | `/public/settings` | عمومی |
| GET | `/public/staff` | عمومی |
| GET | `/public/achievements` | عمومی |
| GET | `/public/gallery` | عمومی |
| GET | `/public/gallery/{id}` | عمومی |
| POST | `/public/contact` | عمومی |
| GET | `/site/staff` | مجوز: content.manage |
| POST | `/site/staff` | مجوز: content.manage |
| PATCH | `/site/staff/{id}` | مجوز: content.manage |
| POST | `/site/staff/{id}/photo` | مجوز: content.manage |
| DELETE | `/site/staff/{id}` | مجوز: content.manage |
| GET | `/site/achievements` | مجوز: content.manage |
| POST | `/site/achievements` | مجوز: content.manage |
| PATCH | `/site/achievements/{id}` | مجوز: content.manage |
| POST | `/site/achievements/{id}/image` | مجوز: content.manage |
| DELETE | `/site/achievements/{id}` | مجوز: content.manage |
| GET | `/site/gallery` | مجوز: content.manage |
| POST | `/site/gallery` | مجوز: content.manage |
| PATCH | `/site/gallery/{id}` | مجوز: content.manage |
| POST | `/site/gallery/{id}/images` | مجوز: content.manage |
| DELETE | `/site/gallery/{id}/images/{image_id}` | مجوز: content.manage |
| DELETE | `/site/gallery/{id}` | مجوز: content.manage |
| GET | `/site/contact-messages` | مجوز: content.manage |
| POST | `/site/contact-messages/{id}/status` | مجوز: content.manage |
| DELETE | `/site/contact-messages/{id}` | مجوز: content.manage |
| GET | `/reports/overview` | مجوز: reports.view |
| GET | `/reports/students` | مجوز: students.view |
| GET | `/reports/preregistrations` | مجوز: prereg.view |

## افزوده‌های این نسخه

| روش | مسیر | دسترسی |
|---|---|---|
| POST | `/auth/otp/request` | عمومی (CSRF) — ارسال کد پیامکی به موبایل والد |
| POST | `/auth/otp/verify` | عمومی (CSRF) — تأیید کد و ورود |
| GET | `/site/gallery/{id}` | مجوز: content.manage |
| GET | `/site/slots` | مجوز: content.manage — فهرست جایگاه تصویر صفحهٔ اصلی |
| POST | `/site/slots/{name}` | مجوز: content.manage — فیلد `image` |
| DELETE | `/site/slots/{name}` | مجوز: content.manage |
| GET | `/site/texts` | مجوز: content.manage — همهٔ متن‌های ثابت سایت |
| PUT | `/site/texts` | مجوز: content.manage — `{key, lang, value}`؛ مقدار خالی = بازگشت به پیش‌فرض |
| GET | `/reports/monthly-averages` | مجوز: reports.view — میانگین ماهانهٔ نمرات (۶ ماه) |
| GET | `/finance/students` | مجوز: finance.view — وضعیت پرداخت هر دانش‌آموز (q, status, page) |

اطلاعیه‌ها: `audience_type` می‌تواند `all`، `parents`، `teachers`، `grades`، `classes` یا `students` باشد (با `grades[]`، `class_ids[]`، `student_ids[]`). همهٔ اطلاعیه‌های منتشرشده جز دستهٔ `news` برای پدر و مادر پیامک هم می‌شود.

## گزارش‌های آمادهٔ هوشمند (v3)
- `GET /reports/smart` — فهرست گزارش‌های مجاز برای کاربر (مدیر/معاون).
- `GET /reports/smart?type=<absent_today|late_today|not_recorded|top_absent|class_absent|declining|debtors|pending_consents>[&date=YYYY-MM-DD]` — خروجی `{title, columns, rows, count}`. هر نوع به مجوز مربوط خودش وابسته است (مثلاً `debtors` ← `finance.view`).

## مدرک مرخصی (v4)
- `POST /parent/absence-requests` (multipart) فیلد اختیاری `file` (jpg/png/pdf).
- `GET /files/leave/{id}` — دانلود مدرک (والد همان دانش‌آموز یا دارندهٔ `absence.review`).
- لیست‌های `/parent/absence-requests` و `/absence-requests` فیلد `file_id` دارند.

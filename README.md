# 📩 BMBP: Bulk Message Broadcast Platform

![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white) ![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white) ![Python](https://img.shields.io/badge/Python-3776AB?logo=python&logoColor=white) ![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?logo=bootstrap&logoColor=white) ![ADB](https://img.shields.io/badge/Android_Debug_Bridge-3DDC84?logo=android&logoColor=white)

**Final-year engineering project.** Upload one CSV of contacts and send personalised **emails and SMS to every recipient**, without paying for a third-party SMS gateway.

## 💡 Why
Colleges, clinics and small businesses still send notices by hand or pay per SMS. BMBP turns any Android phone into a free SMS gateway and any Gmail or SMTP account into a bulk mailer.

## ⚙️ How it works
```
CSV upload ──► PHP (upload_excel.php) ──┬──► PHPMailer ──► SMTP ──► inboxes
                                        └──► sendSmsPy.py ──► ADB ──► Android phone ──► SMS
             MySQL logs every uploaded batch (excels_paths)
```
- **Email:** each row becomes a personalised email (name, subject, body) sent through PHPMailer over SMTP/SSL
- **SMS:** a Python script drives a USB-connected Android phone over **ADB** and sends each message from the phone's own SIM
- **History:** every upload is stored and logged in MySQL

## 🚀 Setup (XAMPP)
1. Copy the folder into `htdocs/` and import `database/excels_paths.sql` into a `msgsender` database.
2. `cp config.example.php config.php` and fill in DB + SMTP details (for Gmail, use an [App Password](https://myaccount.google.com/apppasswords)).
3. For SMS: install Python 3 and Android platform-tools, enable USB debugging, and connect the phone.
4. Open `http://localhost/bmbp-bulk-message-broadcast/` and upload a CSV (see `sample_contacts.csv`).

CSV columns: `rollno, name, email, Phone, subject, body, Message`

## 🔐 Security notes
- Credentials live in a git-ignored `config.php`, never in source
- Uploaded file paths are escaped before being passed to the SMS script

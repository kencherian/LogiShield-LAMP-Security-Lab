# LogiShield: LAMP Security Research Lab
**Objective:** To demonstrate the identification and remediation of critical web vulnerabilities in a LAMP environment.

## 🛡️ Vulnerabilities Covered
* **SQL Injection:** Authentication bypass via unsanitized POST parameters.
* **Cross-Site Scripting (XSS):** Session hijacking simulation via reflected input.
* **Local File Inclusion (LFI):** Source code exfiltration using PHP filters and directory traversal.

## 🛠️ Tech Stack
* **Architecture:** LAMP (Linux, Apache, MySQL, PHP) via XAMPP.
* **Tools:** Cursor AI, Python (Automation), Wireshark (Traffic Analysis).

## 🚀 Remediation Implemented
* Switched to **Prepared Statements** (MySQLi) to neutralize SQLi.
* Implemented **Context-Aware Encoding** (htmlspecialchars) to kill XSS.
* Developed a **Strict Whitelist Architecture** to prevent LFI/Traversal.
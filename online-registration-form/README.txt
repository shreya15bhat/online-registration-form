ONLINE STUDENT REGISTRATION FORM
================================

Files:
- index.php   : Registration form (HTML form inside PHP page)
- submit.php  : Receives POST data, validates it and displays a formatted result
- style.css   : Page styling and responsive layout
- script.js   : JavaScript/jQuery form validation

LOCAL TESTING (PHP required):
1. Install PHP on your computer, or use a local PHP environment.
2. Open this folder in VS Code.
3. Open Terminal in this folder.
4. Run: php -S localhost:8000
5. Visit: http://localhost:8000

DEPLOYMENT:
1. Create an account with a PHP-supported hosting provider.
2. Create a hosting account / website and open its File Manager.
3. Upload the contents of this folder (not the ZIP itself) into the website's public web directory.
   On many shared hosts this folder is named htdocs or public_html.
4. Make sure index.php is in the root of that public directory.
5. Open your hosting URL and test the form.

NOTES:
- This sample does not use MySQL because the assignment only asks to display submitted details.
- The form sends data using POST. The result is displayed by submit.php.
- Submitted details are not saved permanently.
- For a real public form, avoid collecting unnecessary personal information and add a privacy notice.
- jQuery is loaded from its official CDN, so an internet connection is needed for the jQuery script.

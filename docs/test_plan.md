SANO Daycare Management System – Test Plan

1. Introduction
This test plan describes the tests performed on the SANO Daycare Management System to check whether its main features work correctly.

2. Test Cases
Test ID

Feature

Test Description

Expected Result

TC01

Login

Enter correct administrator email and password.

Administrator logs in successfully.

TC02

Login

Enter an incorrect password.

System rejects the login.

TC03

Login

Submit the login form with empty fields.

System displays a validation message.

TC04

Parents

Register a parent with valid information.

Parent is successfully registered.

TC05

Parents

Register a parent using an email that already exists.

System rejects the duplicate email.

TC06

Parents

Edit an existing parent's information.

Parent information is updated.

TC07

Children

Register a child with valid information.

Child is successfully registered.

TC08

Children

Edit an existing child's information.

Child information is updated.

TC09

Children

Search for a child using their name.

Matching child records appear without reloading the page.

TC10

Children

Search for a name that does not exist.

System displays "No children found."

TC11

Attendance

Record attendance for a child.

Attendance record is saved successfully.

TC12

Payments

Register a payment with valid information.

Payment record is saved successfully.

TC13

Security

Access a protected page without logging in.

System redirects the user to the login page.

TC14

Logout

Click the logout link.

User session ends and the login page appears.

3. Testing Environment
Operating System: Windows

Local Server: XAMPP

Web Server: Apache

Database: MySQL

Programming Language: PHP

Browser: Google Chrome

Code Editor: Visual Studio Code

4. Conclusion
Testing helps ensure that the SANO Daycare Management System works correctly. The tests cover authentication, parent management, child management, attendance, payments, live search, and security.
# Ocean View Resort - Test Plan

## 1. Introduction
This document outlines the test strategy, scope, environment, and test cases for the Ocean View Resort Online Room Reservation System.

## 2. Test Scope
- **Authentication**: Login and Logout
- **Reservation Management**: Adding new reservations, searching reservations
- **Billing**: Calculating bills and printing
- **Validation**: Form inputs, date logic, unique constraints
- **Platform**: Web browsers (Chrome, Firefox, Safari)

## 3. Test Cases

| TC-ID  | Module | Test Scenario | Steps | Expected Result | Pass/Fail |
|---|---|---|---|---|---|
| TC-01 | Login | Valid Login | 1. Enter `admin` auth <br> 2. Submit | User redirected to dashboard with success message | |
| TC-02 | Login | Invalid Login | 1. Enter `admin` `wrongpass` <br> 2. Submit | Error message "Login failed" | |
| TC-03 | Add Res. | Valid Reservation | 1. Navigate to Add Reservation <br> 2. Enter R100, John Doe, 071234567, Dates <br> 3. Click Save | Success message "Reservation created successfully" | |
| TC-04 | Add Res. | Duplicate Reservation No | 1. Repeat TC-03 using `R100` | Error message "Reservation number already exists" | |
| TC-05 | Add Res. | Invalid Dates | 1. Set Check-out date before Check-in date <br> 2. Click Save | HTML5 constraint or API Error message | |
| TC-06 | Add Res. | Invalid Phone format | 1. Enter `abcde` in contact | Error message "Invalid phone format" | |
| TC-07 | View Res. | Search Existing | 1. Go to View Reservation <br> 2. Enter valid reservation number | Reservation details displayed in table | |
| TC-08 | View Res. | Search Non-existent | 1. Enter invalid/dummy reservation number | Error message "Not found" | |
| TC-09 | Billing | Generate Bill | 1. Go to Billing page <br> 2. Enter valid res number | Invoice displayed with correct night calculation and Total | |
| TC-10 | Auth | Secure Pages | 1. Open browser <br> 2. Go to `dashboard.html` without logging in | Redirected to `index.html` login page | |

## 4. Automation script
Since the application uses a REST API and vanilla JavaScript, testing can be automated using PHPUnit (Backend) or simply using a cURL test script for the endpoints if PHPUnit is not available. See `tests/api_tests.php` for basic endpoint tests.

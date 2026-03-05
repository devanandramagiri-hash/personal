PROJECT REQUIREMENTS
Build a Chess Academy Web Application with the following modules:
1️⃣ TECHNOLOGY STACK
Backend: Core PHP (OOP, MVC structure)
Database: MySQL
Frontend: HTML5, CSS3, Bootstrap 5
JavaScript: Vanilla JS + AJAX
Authentication: Secure session-based login
Payment Integration: UPI QR / UPI Intent-based integration
Security:
Password hashing using password_hash()
Prepared statements (PDO or MySQLi)
CSRF protection
XSS prevention
Role-based access control
2️⃣ USER ROLES
👤 1. Admin
👤 2. Student / User
3️⃣ AUTHENTICATION MODULE
User Registration
Name
Email
Phone
Password
Age
Skill level (Beginner / Intermediate / Advanced)
Login
Email + Password
Role-based redirection
Admin → Admin Dashboard
User → User Dashboard
4️⃣ ADMIN FEATURES
📊 Admin Dashboard
Total Users
Total Active Tournaments
Total Registrations
Revenue Summary
Pending Payments
Discount Codes Active
♟ Tournament Management
Admin should be able to:
Create Tournament
Title
Description
Entry Fee
Start Date
End Date
Max Participants
Tournament Type (Online / Offline)
Edit Tournament
Delete Tournament
Enable / Disable Tournament
View Participants
Export Participants (CSV)
💳 Payment Monitoring
View payment status per user
Filter by tournament
Payment success / failed report
Revenue report per tournament
🎟 Discount Code Management
Admin should be able to:
Create Discount Code
Code Name
Discount Type (Flat / Percentage)
Value
Expiry Date
Max Usage Limit
Applicable Tournament
Enable / Disable Code
View Usage Count
5️⃣ USER FEATURES
👤 User Dashboard
View profile
Edit profile
View available tournaments
Register for tournament
Apply discount code
Make payment via UPI
View registered tournaments
Download payment receipt
6️⃣ UPI PAYMENT INTEGRATION
Implement UPI payment with:
Option 1:
Generate dynamic UPI QR code
Format:
upi://pay?pa=merchant@upi&pn=ChessAcademy&am=amount&cu=INR&tn=tournament_name
Option 2:
UPI Intent link for mobile
Payment Flow:
User clicks Register
Discount applied (if valid)
Final amount calculated
UPI QR generated
User uploads payment screenshot
Admin verifies payment
Admin approves → Registration confirmed
Include:
Payment table
Status: Pending / Approved / Rejected
Timestamp logging
7️⃣ DATABASE DESIGN
Generate full SQL schema including:
Tables:
users
roles
tournaments
registrations
payments
discount_codes
discount_usage
admin_logs
Include:
Primary Keys
Foreign Keys
Indexing
Proper relationships
8️⃣ DASHBOARD ANALYTICS
Admin dashboard should show:
Revenue per tournament (chart)
Monthly revenue
Registration trends
Payment success rate
Most popular tournament
Use:
Chart.js for visualization
9️⃣ SECURITY REQUIREMENTS
CSRF token validation on all forms
Input validation & sanitization
SQL injection prevention
Session timeout
Admin route protection middleware
🔟 UI REQUIREMENTS
Modern Chess-themed UI
Dark + Light mode toggle
Responsive design
Sidebar navigation for Admin
Cards for stats
Clean typography
1️⃣1️⃣ CODE STRUCTURE
Use MVC folder structure:
/app
/controllers
/models
/views
/config
/public
/assets
/uploads
/routes.php
index.php
1️⃣2️⃣ ADDITIONAL FEATURES (Optional but recommended)
Email notification after successful registration
Forgot password functionality
Admin activity logs
Pagination for reports
Search & filters
OUTPUT FORMAT
Generate:
Full project folder structure
Database SQL script
Core configuration files
Sample controllers
Sample models
Sample views
Payment integration code
Dashboard implementation
Step-by-step deployment instructions
Code must be well commented and production-ready.
Do not provide pseudo code — provide actual working PHP code.
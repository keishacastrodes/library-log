Library Book Borrowing Log

A web-based library management system developed using Laravel. It helps manage book records and monitor borrowing and returning transactions in a school library.

Project Description
-The Library Book Borrowing Log is designed to help librarians organize book information and keep track of borrowing activities. It records borrower information, borrowing dates, due dates, and return dates.

The system also monitors available book copies and identifies overdue borrowing records.

Features

Book Management
-Add new books.
-View book details.
-Edit book information.
-Delete book records.
-Monitor available book copies.
-View the borrowing history of each book.

Borrowing Management
-Record book borrowing transactions.
-Store borrower names and ID numbers.
-Record borrowing dates and due dates.
-Process book returns.
-Automatically update available book copies.

Borrowing Status
-View all borrowing records.
-Filter records by status.
-Identify borrowed, overdue, and returned books.
-Display return dates in the borrowing history.

Validation
-Validate required input fields.
-Prevent duplicate ISBN entries.
-Validate book and borrowing information.

Technologies Used
-PHP
-Laravel
-SQLite
-HTML
-CSS
-Bootstrap

Database
-This project uses SQLite as its database.
-The database file is located at: database/database.sqlite

Main database tables:
Table: books  
Description: Stores book information and available copies.
     
Table: borrowings
Description: Stores borrowing and returning transactions.

Table: users
Description: Stores user-related records.
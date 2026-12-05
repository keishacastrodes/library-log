# Library Book Borrowing Log

A web-based library management system developed using **Laravel**. It helps manage book records and monitor borrowing and returning transactions in a school library.

## Project Description

The Library Book Borrowing Log is designed to help librarians organize book information and keep track of borrowing activities.

It records borrower information, borrowing dates, due dates, and return dates. The system also monitors available book copies and identifies overdue borrowing records.

## Features

### 1. Book Management
- Add new books
- View book details
- Edit book information
- Delete book records
- Monitor available book copies
- View the borrowing history of each book

### 2. Borrowing Management
- Record book borrowing transactions
- Store borrower names and ID numbers
- Record borrowing dates and due dates
- Process book returns
- Automatically update available book copies

### 3. Borrowing Status
- View all borrowing records
- Filter records by status
- Identify borrowed, overdue, and returned books
- Display return dates in the borrowing history

### 4. Validation
- Validate required input fields
- Prevent duplicate ISBN entries
- Validate book and borrowing information

## Technologies Used

- PHP
- Laravel
- SQLite
- HTML
- CSS
- Bootstrap

## Database

This project uses **SQLite** as its database.

**Database file:**
`database/database.sqlite`

### Main Database Tables

| Table | Description |
|---|---|
| `books` | Stores book information and available copies. |
| `borrowings` | Stores borrowing and returning transactions. |
| `users` | Stores user-related records. |

## Developer

Developed individually as a Laravel mini project for academic purposes.
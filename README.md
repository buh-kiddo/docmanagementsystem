# Document Management System

A comprehensive document management system for creating, managing, and tracking various business documents including quotations, purchase orders, invoices, and receipts.

## Features

- **Multi-document Support**: Create and manage quotations, purchase orders, invoices, and receipts
- **Modern UI**: Clean, responsive interface for easy document creation and management
- **Dynamic Calculations**: Automatic calculation of totals, taxes, discounts, and shipping
- **Client Management**: Store and manage client information
- **Document Tracking**: Track document status and approvals
- **PDF Generation**: Generate professional PDF documents
- **User Authentication**: Secure login and role-based access control

## Technical Stack

- **Backend**: PHP
- **Frontend**: HTML, CSS, JavaScript, Bootstrap
- **Database**: MySQL
- **PDF Generation**: Custom PDF generator

## Installation

1. Clone the repository to your web server directory:
   ```
   git clone https://github.com/buh-kiddo/docmanagementsystem.git
   ```

2. Import the database schema from `database/schema.sql`

3. Configure your database connection in `config/database.php`

4. Access the application through your web browser

## Usage

1. Log in with your credentials
2. Navigate to the Documents section
3. Create a new document by selecting the document type
4. Fill in the required information
5. Save or publish the document

## Development

This project follows the MVC (Model-View-Controller) architecture:
- **Models**: Handle data and business logic
- **Views**: Handle the presentation layer
- **Controllers**: Handle user input and application flow

## License

MIT License

## Contact

For questions or support, please open an issue on GitHub.

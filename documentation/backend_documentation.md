# MTenders API - Backend Documentation

## Table of Contents
1. [Introduction](#introduction)
2. [System Architecture](#system-architecture)
3. [Authentication and Authorization](#authentication-and-authorization)
4. [API Endpoints](#api-endpoints)
5. [Database Schema](#database-schema)
6. [Core Business Logic](#core-business-logic)
7. [Payment Integration](#payment-integration)
8. [Email Notifications](#email-notifications)
9. [Security Considerations](#security-considerations)

## Introduction

MTenders API is a Laravel-based backend system that facilitates the application, processing, and delivery of bid bonds and performance bonds. The system allows users to register, apply for bid/performance bonds, make payments, and receive the final bid bond documents via email.It also includes features for referral tracking, user management, and administrative oversight.

### Key Features
- User registration and authentication
- Bid bond application processing
- Payment integration with MPESA
- PDF generation for bid bond documents
- Email delivery of bid bonds
- Referral system for tracking user acquisitions
- Administrative dashboard for monitoring and management

## System Architecture

The MTenders API is built on the Laravel PHP framework, following the MVC (Model-View-Controller) architectural pattern. The system consists of the following components:

### Core Components
- **Controllers**: Handle HTTP requests and responses
- **Models**: Represent database entities and business logic
- **Routes**: Define API endpoints
- **Middleware**: Handle authentication and request validation
- **Services**: Encapsulate complex business logic
- **Mail**: Handle email notifications
- **Jobs**: Process background tasks

### Directory Structure
```
mtendersapi/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── API/
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── Dashboard/
│   │   │   │   │   ├── BidbondsController.php
│   │   │   │   │   ├── AdminReferralsController.php
│   │   │   │   │   ├── PerformancebondsController.php
│   │   │   │   │   ├── ReferralController.php
│   │   │   │   │   └── ...
│   ├── Models/
│   │   ├── User.php
│   │   ├── Bidbond.php
│   │   ├── Tender.php
│   │   └── ...
│   ├── Mail/
│   │   ├── BidbondRequested.php
│   │   └── ...
│   ├── Services/
│   │   ├── PaymentService.php
│   │   └── ...
├── routes/
│   ├── api.php
│   └── ...
├── database/
│   ├── migrations/
│   └── ...
└── ...
```

## Authentication and Authorization

The system uses Laravel Passport for API authentication, implementing OAuth 2.0 token-based authentication.

### Authentication Flow
1. User registers or logs in through the API
2. System validates credentials and issues an access token
3. Further requests include the token in the Authorization header
4. Protected routes verify the token before processing requests

### User Roles and Permissions
- **Regular Users**: Can apply for bid bonds, view their own applications
- **Employees**: Regular users with referral capabilities
- **Agents**: Users who can refer others to the platform
- **Administrators**: Full access to manage users, applications, and system settings

### Authentication Endpoints
- `POST /api/v1/register`: Register a new user
- `POST /api/v1/login`: Authenticate and receive access token
- `POST /api/v1/logout`: Invalidate current access token
- `POST /api/v1/reset-password`: Request password reset
- `POST /api/v1/verify-account`: Verify user account
- `POST /api/v1/recover-account`: Recover user account

## API Endpoints

The API is versioned with a prefix of `/api/v1` and organized into logical groups.

### Authentication Endpoints
- `POST /api/v1/register`: Register a new user
- `POST /api/v1/login`: Authenticate user and get token
- `POST /api/v1/logout`: Logout and invalidate token
- `POST /api/v1/reset-password`: Request password reset
- `POST /api/v1/verify-account`: Verify user account
- `POST /api/v1/recover-account`: Recover user account

### Bid Bond Endpoints
- `GET /api/v1/dashboard/bidbonds`: List all bid bonds (filtered by user for non-admins)
- `POST /api/v1/dashboard/bidbonds`: Create a new bid bond application
- `GET /api/v1/dashboard/bidbonds/{id}`: Get details of a specific bid bond+
- 
- `GET /api/v1/dashboard/bidbonds/{id}/view`: View a bid bond
- `GET /api/v1/dashboard/bidbonds/{id}/document`: Get bid bond document
- `POST /api/v1/dashboard/bidbonds/{id}/document`: Upload bid bond document
- `POST /api/v1/dashboard/bidbonds/getpricing`: Get pricing for a bid bond
- `POST /api/v1/dashboard/bidbonds/get-payment`: Get payment information
- `POST /api/v1/dashboard/bidbonds/confirm-payment`: Confirm payment for a bid bond
- `POST /api/v1/dashboard/bidbonds/makepayment`: Initiate payment for a bid bond
- `POST /api/v1/dashboard/bidbonds/{id}/decline`: Decline a bid bond

### Payment Endpoints
- `POST /api/v1/stk_callback`: Callback for MPESA STK push
- `POST /api/v1/dashboard/bidbonds/makepayment`: Initiate MPESA payment
- `POST /api/v1/dashboard/bidbonds/confirm-payment`: Confirm payment status

### Referral Endpoints
- `GET /api/v1/dashboard/generate-admin-unique-code`: Generate admin referral code
- `GET /api/v1/dashboard/agents/generate-code`: Generate agent referral code
- `POST /api/v1/dashboard/refer-user`: Join user to referral program
- `GET /api/v1/dashboard/admin/referrals`: Get admin referrals
- `GET /api/v1/dashboard/employee-referrals`: Get employee referrals

### Referral Metrics Endpoints
- `GET /api/v1/dashboard/admin/metrics/referrals-over-time`: Get referrals over time
- `GET /api/v1/dashboard/admin/metrics/referrals-by-source`: Get referrals by source
- `GET /api/v1/dashboard/admin/metrics/top-referrers`: Get top referrers
- `GET /api/v1/dashboard/admin/metrics/growth-rate`: Get referral growth rate
- `GET /api/v1/dashboard/admin/metrics/conversion`: Get referral conversion metrics
- `GET /api/v1/dashboard/admin/metrics/dashboard-summary`: Get dashboard summary

## Database Schema

The system uses a relational database with the following key tables:

### Users Table
- `id`: Primary key
- `name`: User's first name
- `surname`: User's surname
- `last_name`: User's last name
- `email`: User's email address (unique)
- `password`: Hashed password
- `phone_number`: User's phone number
- `id_number`: National ID number
- `unique_id`: Unique identifier
- `phone_number_verified_at`: Timestamp of phone verification
- `active`: User active status
- `role_id`: Foreign key to roles table
- `is_admin`: Boolean flag for admin status

### Bidbonds Table
- `id`: Primary key
- `tender_id`: Foreign key to tenders table
- `charge`: Bid bond charge amount
- `indemnity_cost`: Indemnity cost
- `excise_duty`: Excise duty amount
- `total`: Total cost
- `template_id`: Foreign key to bond_templates table
- `created_by`: Foreign key to users table
- `unique_id`: Unique identifier for the bid bond
- `paid`: Payment status
- `status`: Status of the bid bond (pending, confirmed, declined)
- `document`: Path to the bid bond document
- `bank_id`: Foreign key to banks table (optional)
- `insurance_company_id`: Foreign key to insurance_companies table (optional)
- `signature1`: Path to first signature
- `signature1_name`: Name of first signatory
- `signature1_title`: Title of first signatory
- `signature2`: Path to second signature
- `signature2_name`: Name of second signatory
- `signature2_title`: Title of second signatory

### Tenders Table
- `id`: Primary key
- `number`: Tender number
- `purpose`: Purpose of the tender
- `addressee`: Addressee of the tender
- `effective_date`: Effective date of the tender
- `amount`: Tender amount
- `period`: Tender period in days
- `company_id`: Foreign key to companies table
- `counterparty_id`: Foreign key to counterparties table

### Payments Table
- `id`: Primary key
- `transaction_id`: Payment transaction ID
- `date_time`: Date and time of payment
- `amount`: Payment amount
- `account`: Account reference (bid bond unique ID)
- `phone`: Phone number used for payment
- `status`: Payment status (pending, completed, failed, timed_out)

### Referrals Table
- `id`: Primary key
- `user_id`: Foreign key to users table (referred user)
- `employee_id`: Foreign key to employees table (optional)
- `agent_id`: Foreign key to agents table (optional)
- `admin_id`: Foreign key to users table (admin who referred, optional)
- `referral_code`: Referral code used
- `is_admin_referral`: Boolean flag for admin referrals

## Core Business Logic

### Bid Bond Application Process
1. User submits bid bond application with tender details
2. System validates the application data
3. System calculates charges based on tender amount and user role
4. Tender record is created
5. Bid bond record is created with pending status
6. User is notified of successful application

### Payment Processing
1. User initiates payment for a bid bond
2. System formats phone number for MPESA
3. System initiates STK push to user's phone
4. User confirms payment on their phone
5. MPESA sends callback to the system
6. System updates payment status
7. If payment is successful, bid bond status is updated to confirmed

### Bid Bond Generation and Delivery
1. System generates PDF document using the selected template
2. Document is populated with tender and company details
3. QR code is generated for verification
4. Signatures are added to the document
5. PDF is saved to the server
6. Bid bond record is updated with document path
7. Email with PDF attachment is sent to customer and administrators

### Referral System
1. Employees, agents, or admins generate unique referral codes
2. New users register with a referral code
3. System identifies the referrer type (employee, agent, or admin)
4. Referral relationship is recorded in the database
5. Referral metrics are tracked for reporting and analysis

## Payment Integration

The system integrates with MPESA for mobile payment processing.

### MPESA Integration
- **STK Push**: Initiates payment request to user's phone
- **Callback URL**: Receives payment confirmation from MPESA
- **Transaction Tracking**: Monitors payment status

### Payment Flow
1. User initiates payment with phone number and amount
2. System formats phone number to MPESA format
3. System sends STK push request to MPESA API
4. User receives payment prompt on their phone
5. User enters MPESA PIN to confirm payment
6. MPESA processes payment and sends result to callback URL
7. System updates payment status based on callback data
8. User is notified of payment result

## Email Notifications

The system sends email notifications for various events:

### Bid Bond Emails
- **Bid Bond Requested**: Sent to customer and administrators when a bid bond is requested
- **Bid Bond Approved**: Sent when a bid bond is approved
- **Bid Bond Declined**: Sent when a bid bond is declined

### Email Content
- PDF attachment of the bid bond document
- QR code for verification
- Bid bond details
- Contact information

## Security Considerations

The system implements several security measures:

### Authentication Security
- Password hashing using bcrypt
- Token-based authentication with OAuth 2.0
- Token expiration and refresh mechanisms

### Data Protection
- Input validation for all API endpoints
- CSRF protection for web routes
- Database query parameterization

### Document Security
- QR codes for document verification
- Unique identifiers for each document
- Secure storage of documents

### Payment Security
- Secure communication with payment gateway
- Transaction verification
- Payment status tracking

## Conclusion

The MTenders API provides a robust backend for bid bond processing, with features for user management, payment processing, and document generation. The system is designed to be secure, scalable, and maintainable, with clear separation of concerns and well-defined interfaces.

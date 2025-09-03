# MTenders API - User Flow Documentation

## Table of Contents
1. [Introduction](#introduction)
2. [Key Features Overview](#key-features-overview)
3. [User Registration and Authentication](#user-registration-and-authentication)
4. [Bid Bond Application Process](#bid-bond-application-process)
5. [Payment Process](#payment-process)
6. [Bid Bond Delivery](#bid-bond-delivery)
7. [User Dashboard](#user-dashboard)
8. [Referral System](#referral-system)

## Introduction

This document details the complete user journey within the MTenders API system, from initial registration to receiving a bid bond. It provides a step-by-step guide to the various processes and interactions a user will experience when using the platform.

## Key Features Overview

For a concise summary of capabilities (QR codes, digital signatures, secure authentication, seamless bid bond generation, and client notifications), see documentation/features_overview.md. The section below highlights key points and links to detailed docs:

- Secure authentication with OAuth2 (Laravel Passport), OTP verification, and password reset flows.
- Seamless bid bond generation with dynamic pricing, templates, and PDF output.
- Embedded digital signatures of authorized signatories on generated bonds.
- QR code generation for instant document verification via a verification URL.
- Client notifications at each critical lifecycle step (OTP, application received, approval, delivery).

## User Registration and Authentication

### User Registration Flow

1. **Access Registration Page**
   - User navigates to the registration page of the application

2. **Enter Personal Information**
   - User provides required personal details:
     - First name
     - Last name
     - Email address
     - Password
     - Phone number (for verification)
   - User can optionally enter a referral code if they were referred by an existing user

3. **Submit Registration**
   - System validates the input data
   - If validation passes, a new user account is created
   - If the user entered a referral code, the system records the referral relationship

4. **Account Verification**
   - System sends a verification code to the user's phone number
   - User enters the verification code to verify their account
   - Upon successful verification, the account is activated

### User Login Flow

1. **Access Login Page**
   - User navigates to the login page of the application

2. **Enter Credentials**
   - User enters their email address and password

3. **Authentication**
   - System validates the credentials
   - If valid, the system generates an access token
   - User is redirected to their dashboard

### Password Recovery Flow

1. **Access Recovery Page**
   - User navigates to the password recovery page

2. **Enter Email**
   - User enters their registered email address

3. **Verification**
   - System sends a password reset link to the user's email
   - User clicks the link to access the password reset page

4. **Reset Password**
   - User enters a new password
   - System updates the user's password
   - User is redirected to the login page

## Bid Bond Application Process

### Preparing for Application

1. **Company Setup**
   - User must have at least one company registered in the system
   - Company details include:
     - Company name
     - Registration number
     - Postal address
     - Physical address
     - Contact information

2. **Access Bid Bond Application**
   - From the dashboard, user navigates to "Bid Bonds" section
   - User clicks "Apply for Bid Bond" button

### Bid Bond Application Steps

1. **Enter Tender Details**
   - User selects their company from the dropdown
   - User enters tender details:
     - Tender number
     - Tender purpose
     - Addressee (the entity requesting the bid bond)
     - Tender amount
     - Validity period (in days)
     - Start date

2. **Select Template**
   - User selects a bid bond template from available options
   - System displays a preview of the selected template

3. **Upload Supporting Documents (Optional)**
   - User can upload supporting documents for the bid bond
   - Supported formats include PDF, DOC, DOCX, JPG, JPEG, PNG
   - Maximum file size is 10MB

4. **Review Application**
   - System displays a summary of the bid bond application
   - User reviews all details for accuracy

5. **Submit Application**
   - User submits the bid bond application
   - System validates all inputs
   - System calculates the charges based on the tender amount and user role
   - System creates a tender record and a bid bond record with pending status
   - User is redirected to the payment page

## Payment Process

### Payment Initiation

1. **View Payment Details**
   - System displays the calculated charges for the bid bond
   - Charges include:
     - Bid bond charge
     - Indemnity cost (if applicable)
     - Excise duty (if applicable)
     - Total amount

2. **Select Payment Method**
   - Currently, the system supports MPESA mobile payment
   - User enters their phone number for MPESA payment

3. **Initiate Payment**
   - User clicks "Pay Now" button
   - System formats the phone number to MPESA format
   - System initiates an STK push to the user's phone

### Payment Confirmation

1. **Receive MPESA Prompt**
   - User receives an STK push notification on their phone
   - Prompt displays the payment amount and recipient

2. **Authorize Payment**
   - User enters their MPESA PIN to authorize the payment
   - MPESA processes the payment

3. **Payment Verification**
   - MPESA sends a callback to the system with the payment status
   - System updates the payment record with the status
   - If payment is successful, the bid bond status is updated to "confirmed"
   - User is redirected to a payment confirmation page

4. **Payment Receipt**
   - System displays a payment receipt with transaction details
   - User can download or print the receipt for their records

## Bid Bond Delivery

### Document Generation

1. **Bid Bond Processing**
   - Once payment is confirmed, the system begins processing the bid bond
   - System generates a PDF document using the selected template
   - Document is populated with:
     - Tender details
     - Company information
     - Counterparty information
     - Signatures
     - QR code for verification

2. **Document Verification**
   - System adds a unique identifier to the document
   - System generates a QR code that links to a verification page
   - QR code is embedded in the PDF document

### Document Delivery

1. **Email Notification**
   - System sends an email to the user with:
     - Confirmation message
     - Bid bond details
     - PDF attachment of the bid bond
     - Instructions for verification

2. **SMS Notification**
   - System sends an SMS to the user's phone number
   - SMS contains a confirmation message and reference number

3. **Download from Dashboard**
   - User can also download the bid bond from their dashboard
   - Bid bond is available in the "My Bid Bonds" section
   - User can view, download, or print the document

## User Dashboard

### Dashboard Overview

1. **Home Dashboard**
   - Displays summary statistics:
     - Total bid bonds
     - Pending bid bonds
     - Confirmed bid bonds
     - Recent activity

2. **My Bid Bonds**
   - Lists all bid bonds applied for by the user
   - Displays status (pending, confirmed, declined)
   - Allows filtering and searching

3. **My Companies**
   - Lists all companies registered by the user
   - Allows management of company details

4. **My Profile**
   - Displays user profile information
   - Allows updating of personal details
   - Provides password change functionality

### Bid Bond Management

1. **View Bid Bond Details**
   - User can click on any bid bond to view details
   - Details include:
     - Tender information
     - Payment information
     - Document status
     - Timeline of actions

2. **Download Bid Bond**
   - User can download the bid bond document in PDF format
   - Document includes all necessary signatures and verification QR code

3. **Track Status**
   - User can track the status of their bid bond application
   - Status updates are displayed in real-time

## Referral System

### Referral Generation

1. **Access Referral Section**
   - User navigates to the referral section in their dashboard
   - System displays current referral statistics

2. **Generate Referral Code**
   - If user is an employee, agent, or admin, they can generate a referral code
   - System generates a unique referral code
   - User can copy the code or share it directly

### Referral Sharing

1. **Share Referral Code**
   - User can share their referral code through:
     - Direct link
     - Email
     - Social media
     - SMS

2. **Track Referrals**
   - User can view their referral statistics:
     - Number of referrals
     - Conversion rate
     - Referral status

### Referral Redemption

1. **New User Registration with Referral Code**
   - New user enters the referral code during registration
   - System validates the referral code
   - System creates a referral relationship in the database

2. **Referral Confirmation**
   - Both the referrer and the referred user receive confirmation
   - Referral is tracked in the system for reporting

## Conclusion

This document outlines the complete user journey within the MTenders API system, from registration to receiving a bid bond. The system provides a streamlined process for applying for bid bonds, making payments, and receiving documents electronically. The user-friendly interface and clear workflow ensure a smooth experience for all users.

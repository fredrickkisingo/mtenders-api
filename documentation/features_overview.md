# MTenders API - Key Features Overview

This document outlines the core capabilities of the MTenders platform, from secure authentication to seamless bid bond generation, document integrity (QR codes and digital signatures), and client notifications throughout the process.

## 1. Secure Registration & Authentication
- OAuth2 token-based authentication via Laravel Passport for API access.
- Email and password login with server-side validation.
- Multi-step onboarding with phone/email verification codes (OTP) for account activation.
- Password reset flows using secure, time-limited reset links.
- Role- and permission-aware endpoints secured via Laravel middleware and policies.

## 2. Seamless Bid Bond Generation Workflow
- Guided application flow capturing tender reference, procuring entity, bid amount, and validity.
- Dynamic premium calculation using business rules  with taxes/fees support.
- Attachment handling for company documents (e.g., CR12, PIN, Certificates) with validation.
- Automatic population of bond templates using pre-configured bid bond templates.
- Server-side PDF rendering and storage thus ensuring secure storage of documents is achieved.

## 3. Digital Signatures on Bonds
- Centralized management of authorized signatories
- Latest approved signatures are embedded in generated bonds alongside signatory names/titles.
- Storage and retrieval of signature image assets with audit-friendly metadata.
- Template logic ensures proper placement and formatting for official presentation.

## 4. QR Code-Based Document Verification
- Automatic QR code generation for each issued bond.
- QR encodes a verification URL that resolves to the bond verification process.
- QR code is embedded in the PDF template (layouts/bond-templates.blade.php) for offline copies.
- Enables quick authenticity checks by clients and procuring entities via mobile scan.

## 5. End-to-End Notifications
- OTP and password delivery via Notification Channels (e.g., SMS, Email).
- Email notifications for bid bond lifecycle events (e.g., when bidbond is requested) to keep clients informed.
- Optional notifications to internal operators for review/approval steps.


## 6. Verification & Compliance
- Verification endpoints to validate QR-linked bonds (ensures status, reference, and tamper checks).
- Signed and stamped output with immutable identifiers to support audit trails.
- Access controls on sensitive resources are enforced through policies and middleware .

## 7. User Dashboard & Reporting
- Dashboard endpoints summarizing applications, issued bonds, statuses, and balances.
- Referral tracking and metrics (see documentation/referral_metrics_api.md) for growth programs.
- Export/download capabilities for documents and receipts.

## 8. Payments & Receipting
- Safaricom Daraja API supports receipt generation and delivery to the client upon successful payment.
- Payment processing and receipt generation are handled within the platform.

## 9. Developer & Ops Friendly
- RESTful API design with clear controllers under app/Http/Controllers/API/Dashboard.
- Tests for templates and generation flows (tests/Feature/BidbondTemplateTest.php).
- Deployment guides and environment setup documentation are provided in the repo.

## Related Documentation
- documentation/user_flow_documentation.md — Step-by-step user journey.
- documentation/backend_documentation.md — Architecture, modules, and security details.
- documentation/referral_metrics_api.md — Referral endpoints and metrics.

If you need a more detailed sequence diagram or endpoint-by-endpoint mapping for any of the features above, see backend_documentation.md or reach out to the team to generate an API collection.

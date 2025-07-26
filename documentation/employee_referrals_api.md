# Employee Referrals API Documentation

This document describes the API endpoints for employees to view their referrals.

## Authentication

All endpoints require authentication using the API token. Include the token in the Authorization header:

```
Authorization: Bearer {your_api_token}
```

## Base URL

All endpoints are prefixed with `/api/v1/dashboard/`.

## Endpoints

### List All Referrals

Retrieves a list of all users referred by the authenticated employee.

**URL**: `GET /employee-referrals`

**Auth required**: Yes

**Permissions required**: User must be an employee

**Success Response**:

- **Code**: 200 OK
- **Content example**:

```json
{
  "referrals": [
    {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "phone_number": "1234567890",
      "referral_id": 5,
      "referral_date": "2025-07-26 15:30:45"
    },
    {
      "id": 2,
      "name": "Jane Smith",
      "email": "jane@example.com",
      "phone_number": "0987654321",
      "referral_id": 8,
      "referral_date": "2025-07-26 16:20:10"
    }
  ],
  "total": 2
}
```

**Error Response**:

- **Condition**: If the user is not an employee
- **Code**: 403 Forbidden
- **Content**:

```json
{
  "message": "You are not registered as an employee"
}
```

### Get Referral Count

Returns the total number of referrals for the authenticated employee.

**URL**: `GET /employee-referrals/count`

**Auth required**: Yes

**Permissions required**: User must be an employee

**Success Response**:

- **Code**: 200 OK
- **Content example**:

```json
{
  "total_referrals": 5
}
```

**Error Response**:

- **Condition**: If the user is not an employee
- **Code**: 403 Forbidden
- **Content**:

```json
{
  "message": "You are not registered as an employee"
}
```

### Get Referral Details

Retrieves detailed information about a specific referral.

**URL**: `GET /employee-referrals/{id}`

**URL Parameters**:
- `id`: The ID of the referral to retrieve

**Auth required**: Yes

**Permissions required**: User must be an employee and the referral must belong to them

**Success Response**:

- **Code**: 200 OK
- **Content example**:

```json
{
  "referral": {
    "id": 5,
    "referral_code": "123456",
    "created_at": "2025-07-26 15:30:45",
    "updated_at": "2025-07-26 15:30:45",
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "phone_number": "1234567890",
      "id_number": "ID12345",
      "created_at": "2025-07-26"
    }
  }
}
```

**Error Responses**:

- **Condition**: If the user is not an employee
- **Code**: 403 Forbidden
- **Content**:

```json
{
  "message": "You are not registered as an employee"
}
```

- **Condition**: If the referral doesn't exist or doesn't belong to the employee
- **Code**: 404 Not Found
- **Content**:

```json
{
  "message": "Referral not found or you do not have permission to view it"
}
```

- **Condition**: If the referred user doesn't exist
- **Code**: 404 Not Found
- **Content**:

```json
{
  "message": "Referred user not found"
}
```

## Usage Examples

### Example: List all referrals

```javascript
// Using fetch API
fetch('https://your-api-domain.com/api/v1/dashboard/employee-referrals', {
  method: 'GET',
  headers: {
    'Authorization': 'Bearer your_api_token',
    'Content-Type': 'application/json'
  }
})
.then(response => response.json())
.then(data => console.log(data))
.catch(error => console.error('Error:', error));
```

### Example: Get referral count

```javascript
// Using fetch API
fetch('https://your-api-domain.com/api/v1/dashboard/employee-referrals/count', {
  method: 'GET',
  headers: {
    'Authorization': 'Bearer your_api_token',
    'Content-Type': 'application/json'
  }
})
.then(response => response.json())
.then(data => console.log(data))
.catch(error => console.error('Error:', error));
```

### Example: Get referral details

```javascript
// Using fetch API
const referralId = 5;
fetch(`https://your-api-domain.com/api/v1/dashboard/employee-referrals/${referralId}`, {
  method: 'GET',
  headers: {
    'Authorization': 'Bearer your_api_token',
    'Content-Type': 'application/json'
  }
})
.then(response => response.json())
.then(data => console.log(data))
.catch(error => console.error('Error:', error));
```

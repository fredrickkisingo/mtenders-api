# Admin Referrals Management API Documentation

This document describes the API endpoints for administrators to manage and view referrals in the system.

## Authentication

All endpoints require authentication using the API token. Include the token in the Authorization header:

```
Authorization: Bearer {your_api_token}
```

## Authorization

All endpoints in this document require admin privileges. Only users with `is_admin` set to `true` can access these endpoints.

## Base URL

All endpoints are prefixed with `/api/v1/dashboard/`.

## Endpoints

### List All Referrals

Retrieves a paginated list of all referrals in the system with search capabilities.

**URL**: `GET /admin/referrals`

**Query Parameters**:
- `page`: Page number for pagination (default: 1)
- `per_page`: Number of items per page (default: 10)
- `referrer`: Search term for referrer name or email
- `referred`: Search term for referred user name or email

**Auth required**: Yes

**Permissions required**: Admin

**Success Response**:

- **Code**: 200 OK
- **Content example**:

```json
{
  "referrals": [
    {
      "id": 5,
      "created_at": "2025-07-26 15:30:45",
      "user_id": 10,
      "employee_id": 3,
      "user_name": "John Doe",
      "user_email": "john@example.com",
      "user_phone_number": "1234567890",
      "employee_name": "Jane Smith"
    },
    {
      "id": 8,
      "created_at": "2025-07-26 14:20:10",
      "user_id": 12,
      "employee_id": 3,
      "user_name": "Alice Johnson",
      "user_email": "alice@example.com",
      "user_phone_number": "0987654321",
      "employee_name": "Jane Smith"
    }
  ],
  "meta": {
    "current_page": 1,
    "last_page": 5,
    "per_page": 10,
    "total": 42
  }
}
```

**Error Response**:

- **Condition**: If the user is not an admin
- **Code**: 403 Forbidden
- **Content**:

```json
{
  "message": "Unauthorized. Admin access required."
}
```

### Get Referral Count

Returns the total number of referrals in the system.

**URL**: `GET /admin/referrals/count`

**Auth required**: Yes

**Permissions required**: Admin

**Success Response**:

- **Code**: 200 OK
- **Content example**:

```json
{
  "total_referrals": 42
}
```

**Error Response**:

- **Condition**: If the user is not an admin
- **Code**: 403 Forbidden
- **Content**:

```json
{
  "message": "Unauthorized. Admin access required."
}
```

### Get Employee Details

Retrieves detailed information about a specific employee.

**URL**: `GET /admin/employees/{id}`

**URL Parameters**:
- `id`: The ID of the employee to retrieve

**Auth required**: Yes

**Permissions required**: Admin

**Success Response**:

- **Code**: 200 OK
- **Content example**:

```json
{
  "employee": {
    "id": 3,
    "name": "Jane Smith",
    "email": "jane@company.com",
    "phone": "1234567890",
    "referral_code": "123456",
    "user_id": 5,
    "user": {
      "id": 5,
      "name": "Jane Smith",
      "email": "jane@company.com",
      "phone_number": "1234567890",
      "id_number": "ID12345",
      "active": 1
    },
    "referral_count": 15
  }
}
```

**Error Responses**:

- **Condition**: If the user is not an admin
- **Code**: 403 Forbidden
- **Content**:

```json
{
  "message": "Unauthorized. Admin access required."
}
```

- **Condition**: If the employee doesn't exist
- **Code**: 404 Not Found
- **Content**:

```json
{
  "message": "Employee not found"
}
```

### Get Employee Referrals

Retrieves all referrals for a specific employee.

**URL**: `GET /admin/employees/{id}/referrals`

**URL Parameters**:
- `id`: The ID of the employee

**Auth required**: Yes

**Permissions required**: Admin

**Success Response**:

- **Code**: 200 OK
- **Content example**:

```json
{
  "referrals": [
    {
      "id": 5,
      "created_at": "2025-07-26 15:30:45",
      "referral_code": "123456",
      "user_id": 10,
      "user_name": "John Doe",
      "user_email": "john@example.com",
      "user_phone_number": "1234567890"
    },
    {
      "id": 8,
      "created_at": "2025-07-26 14:20:10",
      "referral_code": "123456",
      "user_id": 12,
      "user_name": "Alice Johnson",
      "user_email": "alice@example.com",
      "user_phone_number": "0987654321"
    }
  ]
}
```

**Error Responses**:

- **Condition**: If the user is not an admin
- **Code**: 403 Forbidden
- **Content**:

```json
{
  "message": "Unauthorized. Admin access required."
}
```

- **Condition**: If the employee doesn't exist
- **Code**: 404 Not Found
- **Content**:

```json
{
  "message": "Employee not found"
}
```

### Get Referral Tree

Retrieves the referral tree for a specific employee.

**URL**: `GET /admin/employees/{id}/referral-tree`

**URL Parameters**:
- `id`: The ID of the employee

**Auth required**: Yes

**Permissions required**: Admin

**Success Response**:

- **Code**: 200 OK
- **Content example**:

```json
{
  "referral_tree": {
    "employee": {
      "id": 3,
      "name": "Jane Smith",
      "email": "jane@company.com",
      "referral_code": "123456"
    },
    "direct_referrals": [
      {
        "id": 5,
        "created_at": "2025-07-26 15:30:45",
        "user_id": 10,
        "user_name": "John Doe",
        "user_email": "john@example.com"
      },
      {
        "id": 8,
        "created_at": "2025-07-26 14:20:10",
        "user_id": 12,
        "user_name": "Alice Johnson",
        "user_email": "alice@example.com"
      }
    ],
    "total_referrals": 2
  }
}
```

**Error Responses**:

- **Condition**: If the user is not an admin
- **Code**: 403 Forbidden
- **Content**:

```json
{
  "message": "Unauthorized. Admin access required."
}
```

- **Condition**: If the employee doesn't exist
- **Code**: 404 Not Found
- **Content**:

```json
{
  "message": "Employee not found"
}
```

## Usage Examples

### Example: List all referrals with search and pagination

```javascript
// Using fetch API
fetch('https://your-api-domain.com/api/v1/dashboard/admin/referrals?page=1&per_page=10&referrer=Jane&referred=John', {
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
fetch('https://your-api-domain.com/api/v1/dashboard/admin/referrals/count', {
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

### Example: Get employee details

```javascript
// Using fetch API
const employeeId = 3;
fetch(`https://your-api-domain.com/api/v1/dashboard/admin/employees/${employeeId}`, {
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

### Example: Get employee referrals

```javascript
// Using fetch API
const employeeId = 3;
fetch(`https://your-api-domain.com/api/v1/dashboard/admin/employees/${employeeId}/referrals`, {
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

### Example: Get referral tree

```javascript
// Using fetch API
const employeeId = 3;
fetch(`https://your-api-domain.com/api/v1/dashboard/admin/employees/${employeeId}/referral-tree`, {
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

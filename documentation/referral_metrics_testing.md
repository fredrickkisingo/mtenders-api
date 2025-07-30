# Testing Guide for Referral Metrics API

This document provides guidance on how to test the newly implemented Referral Metrics API endpoints to ensure they function correctly before integrating with the Vue.js frontend.

## Prerequisites

1. Ensure you have a valid admin user account with an API token
2. Have Postman or a similar API testing tool installed
3. Have some test data in your database (referrals from different sources)

## Testing Process

### 1. Authentication Testing

First, verify that the endpoints properly enforce authentication and authorization:

- Test each endpoint without an authentication token
  - Expected result: 401 Unauthorized response
- Test each endpoint with a non-admin user token
  - Expected result: 403 Forbidden response
- Test each endpoint with a valid admin token
  - Expected result: 200 OK response with data

### 2. Functional Testing

Test each endpoint individually to ensure it returns the expected data:

#### 2.1 Referrals Over Time

**Request:**
```
GET /api/v1/dashboard/admin/metrics/referrals-over-time
```

**Test Cases:**
- Default parameters (no query parameters)
- Different period values: `period=daily`, `period=weekly`, `period=monthly`
- Different date ranges: `start_date=2025-01-01&end_date=2025-07-30`
- Invalid parameters: `period=invalid`

**Verification Points:**
- Response structure matches the documented format
- Labels array contains time periods in the correct format
- Data array contains counts that match the actual referral counts in the database
- Total referrals matches the sum of all data points
- Error handling works for invalid parameters

#### 2.2 Referrals By Source

**Request:**
```
GET /api/v1/dashboard/admin/metrics/referrals-by-source
```

**Test Cases:**
- Default parameters (no query parameters)
- Different date ranges: `start_date=2025-01-01&end_date=2025-07-30`

**Verification Points:**
- Response structure matches the documented format
- Labels array contains ["Employees", "Agents", "Admins"]
- Data array contains counts that match the actual referral counts by source in the database
- Total referrals matches the sum of all data points
- Verify that the counts are accurate by cross-checking with database queries

#### 2.3 Top Referrers

**Request:**
```
GET /api/v1/dashboard/admin/metrics/top-referrers
```

**Test Cases:**
- Default parameters (no query parameters)
- Different limits: `limit=5`, `limit=20`
- Different date ranges: `start_date=2025-01-01&end_date=2025-07-30`

**Verification Points:**
- Response structure matches the documented format
- Labels array contains names of top referrers
- Data array contains referral counts for each referrer
- Verify that the top referrers are correctly identified by cross-checking with database queries
- Verify that the limit parameter works correctly

#### 2.4 Referral Growth Rate

**Request:**
```
GET /api/v1/dashboard/admin/metrics/growth-rate
```

**Test Cases:**
- Default parameters (no query parameters)
- Different periods: `period=weekly`, `period=monthly`
- Different month ranges: `months=6`, `months=24`

**Verification Points:**
- Response structure matches the documented format
- Labels array contains time periods in the correct format
- First dataset contains referral counts
- Second dataset contains growth rates
- Verify that growth rates are calculated correctly
- Average growth rate is calculated correctly

#### 2.5 Referral Conversion Metrics

**Request:**
```
GET /api/v1/dashboard/admin/metrics/conversion
```

**Test Cases:**
- Default parameters (no query parameters)
- Different date ranges: `start_date=2025-01-01&end_date=2025-07-30`

**Verification Points:**
- Response structure matches the documented format
- Labels array contains conversion stages
- Data array contains counts for each stage
- Conversion rates are calculated correctly

#### 2.6 Dashboard Summary

**Request:**
```
GET /api/v1/dashboard/admin/metrics/dashboard-summary
```

**Test Cases:**
- No parameters required

**Verification Points:**
- Response structure matches the documented format
- Summary contains today, this_week, this_month, and total counts
- Change percentages are calculated correctly
- Source distribution counts and percentages are accurate

### 3. Performance Testing

Test the endpoints with different dataset sizes to ensure they perform well:

- Small dataset (few referrals)
- Medium dataset (hundreds of referrals)
- Large dataset (thousands of referrals)

**Verification Points:**
- Response time is acceptable (< 1 second for most endpoints)
- No memory issues or timeouts
- Data aggregation works correctly for large datasets

### 4. Error Handling Testing

Test how the endpoints handle various error conditions:

- Invalid date formats: `start_date=invalid-date`
- End date before start date: `start_date=2025-07-30&end_date=2025-01-01`
- Extremely large date ranges: `start_date=2000-01-01&end_date=2025-07-30`
- Very large limit values: `limit=1000`

**Verification Points:**
- Appropriate error messages are returned
- No server crashes or 500 errors
- Reasonable defaults are applied when possible

### 5. Integration Testing

Once individual endpoints are verified, test the integration with the Vue.js frontend:

- Implement the example Vue components from the documentation
- Verify that the charts render correctly with the API data
- Test filtering and parameter changes
- Verify that error handling works correctly in the UI

## Database Verification Queries

Use these SQL queries to verify the accuracy of the API responses:

### Referrals Over Time (Monthly)
```sql
SELECT 
    DATE_FORMAT(created_at, '%Y-%m') as period,
    COUNT(*) as count
FROM 
    referrals
WHERE 
    created_at BETWEEN '2024-07-30' AND '2025-07-30'
GROUP BY 
    period
ORDER BY 
    period;
```

### Referrals By Source
```sql
-- Employee referrals
SELECT COUNT(*) FROM referrals WHERE employee_id IS NOT NULL;

-- Agent referrals
SELECT COUNT(*) FROM referrals WHERE agent_id IS NOT NULL;

-- Admin referrals
SELECT COUNT(*) FROM referrals WHERE is_admin_referral = 1;
```

### Top Referrers (Employees)
```sql
SELECT 
    e.id, e.name, e.email, COUNT(*) as referral_count
FROM 
    referrals r
JOIN 
    employees e ON r.employee_id = e.id
GROUP BY 
    r.employee_id
ORDER BY 
    referral_count DESC
LIMIT 10;
```

## Troubleshooting Common Issues

### 1. No Data Returned

If an endpoint returns empty arrays or zero counts:

- Verify that there is data in the database for the specified date range
- Check that the SQL queries are correctly filtering by date
- Ensure that the database connection is working

### 2. Incorrect Counts

If the counts don't match what you expect:

- Verify that the SQL queries are correctly grouping and counting
- Check for duplicate records in the database
- Ensure that the date filtering is working correctly

### 3. Performance Issues

If endpoints are slow to respond:

- Check for missing indexes on frequently queried columns (created_at, employee_id, agent_id)
- Consider optimizing the SQL queries with more efficient joins
- For very large datasets, consider implementing pagination or caching

### 4. Chart Rendering Issues

If charts don't render correctly in the Vue frontend:

- Check browser console for JavaScript errors
- Verify that the Chart.js library is correctly imported
- Ensure that the data format matches what Chart.js expects
- For funnel charts, verify that the chartjs-chart-funnel plugin is installed

## Next Steps After Testing

Once testing is complete and all issues are resolved:

1. Deploy the changes to a staging environment for further testing
2. Document any configuration or setup requirements
3. Provide training to admin users on how to use the new metrics
4. Monitor the production deployment for any performance issues

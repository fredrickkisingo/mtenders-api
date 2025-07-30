# Referral Metrics API Documentation

This document provides information about the Referral Metrics API endpoints that can be used to visualize referral data in a Vue charting system.

## Authentication

All API endpoints require authentication. You must include a valid API token in the request headers:

```
Authorization: Bearer {your_api_token}
```

## Base URL

All API endpoints are prefixed with:

```
/api/v1/dashboard/
```

## Endpoints

### 1. Referrals Over Time

Get referrals over time (daily, weekly, monthly) formatted for a line chart.

**URL:** `admin/metrics/referrals-over-time`

**Method:** `GET`

**Parameters:**

| Parameter  | Type   | Required | Default                | Description                                |
|------------|--------|----------|------------------------|--------------------------------------------|
| period     | string | No       | monthly                | Time period (daily, weekly, monthly)       |
| start_date | string | No       | 1 year ago             | Start date in format YYYY-MM-DD            |
| end_date   | string | No       | today                  | End date in format YYYY-MM-DD              |

**Response:**

```json
{
  "chart_data": {
    "type": "line",
    "labels": ["2024-07", "2024-08", "2024-09", "..."],
    "datasets": [
      {
        "label": "Referrals per month",
        "data": [12, 19, 15, "..."],
        "backgroundColor": "rgba(75, 192, 192, 0.2)",
        "borderColor": "rgba(75, 192, 192, 1)",
        "borderWidth": 1
      }
    ]
  },
  "total_referrals": 120,
  "period": "monthly",
  "start_date": "2024-07-30",
  "end_date": "2025-07-30"
}
```

### 2. Referrals By Source

Get referrals by source (employee, agent, admin) formatted for a pie chart.

**URL:** `admin/metrics/referrals-by-source`

**Method:** `GET`

**Parameters:**

| Parameter  | Type   | Required | Default    | Description                     |
|------------|--------|----------|-----------|---------------------------------|
| start_date | string | No       | 1 year ago | Start date in format YYYY-MM-DD |
| end_date   | string | No       | today      | End date in format YYYY-MM-DD   |

**Response:**

```json
{
  "chart_data": {
    "type": "pie",
    "labels": ["Employees", "Agents", "Admins"],
    "datasets": [
      {
        "label": "Referrals by Source",
        "data": [65, 25, 10],
        "backgroundColor": [
          "rgba(255, 99, 132, 0.2)",
          "rgba(54, 162, 235, 0.2)",
          "rgba(255, 206, 86, 0.2)"
        ],
        "borderColor": [
          "rgba(255, 99, 132, 1)",
          "rgba(54, 162, 235, 1)",
          "rgba(255, 206, 86, 1)"
        ],
        "borderWidth": 1
      }
    ]
  },
  "total_referrals": 100,
  "start_date": "2024-07-30",
  "end_date": "2025-07-30"
}
```

### 3. Top Referrers

Get top referrers (employees, agents, admins) formatted for a bar chart.

**URL:** `admin/metrics/top-referrers`

**Method:** `GET`

**Parameters:**

| Parameter  | Type   | Required | Default    | Description                     |
|------------|--------|----------|-----------|---------------------------------|
| limit      | integer| No       | 10         | Number of top referrers to return|
| start_date | string | No       | 1 year ago | Start date in format YYYY-MM-DD |
| end_date   | string | No       | today      | End date in format YYYY-MM-DD   |

**Response:**

```json
{
  "chart_data": {
    "type": "bar",
    "labels": ["John Doe", "Jane Smith", "..."],
    "datasets": [
      {
        "label": "Top Referrers",
        "data": [25, 18, "..."],
        "backgroundColor": "rgba(153, 102, 255, 0.2)",
        "borderColor": "rgba(153, 102, 255, 1)",
        "borderWidth": 1
      }
    ]
  },
  "top_employees": [
    {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "referral_count": 25
    },
    "..."
  ],
  "top_agents": [
    {
      "id": 3,
      "name": "Jane Smith",
      "email": "jane@example.com",
      "referral_count": 18
    },
    "..."
  ],
  "top_admins": [
    "..."
  ],
  "start_date": "2024-07-30",
  "end_date": "2025-07-30"
}
```

### 4. Referral Growth Rate

Get referral growth rate over time formatted for a line chart with dual y-axes.

**URL:** `admin/metrics/growth-rate`

**Method:** `GET`

**Parameters:**

| Parameter | Type    | Required | Default  | Description                                |
|-----------|---------|----------|----------|--------------------------------------------|
| period    | string  | No       | monthly  | Time period (weekly, monthly)              |
| months    | integer | No       | 12       | Number of months to include in the analysis|

**Response:**

```json
{
  "chart_data": {
    "type": "line",
    "labels": ["2024-07", "2024-08", "..."],
    "datasets": [
      {
        "label": "Referral Count",
        "data": [12, 19, "..."],
        "backgroundColor": "rgba(75, 192, 192, 0.2)",
        "borderColor": "rgba(75, 192, 192, 1)",
        "borderWidth": 1,
        "yAxisID": "y"
      },
      {
        "label": "Growth Rate (%)",
        "data": [0, 58.33, "..."],
        "backgroundColor": "rgba(255, 99, 132, 0.2)",
        "borderColor": "rgba(255, 99, 132, 1)",
        "borderWidth": 1,
        "yAxisID": "y1"
      }
    ]
  },
  "period": "monthly",
  "months": 12,
  "average_growth_rate": 15.5
}
```

### 5. Referral Conversion Metrics

Get referral conversion metrics formatted for a funnel chart.

**URL:** `admin/metrics/conversion`

**Method:** `GET`

**Parameters:**

| Parameter  | Type   | Required | Default    | Description                     |
|------------|--------|----------|-----------|---------------------------------|
| start_date | string | No       | 1 year ago | Start date in format YYYY-MM-DD |
| end_date   | string | No       | today      | End date in format YYYY-MM-DD   |

**Response:**

```json
{
  "chart_data": {
    "type": "funnel",
    "labels": ["Referrals", "Registrations", "Completed Profiles", "Made Transactions"],
    "datasets": [
      {
        "label": "Conversion Funnel",
        "data": [100, 100, 75, 40],
        "backgroundColor": [
          "rgba(255, 99, 132, 0.2)",
          "rgba(54, 162, 235, 0.2)",
          "rgba(255, 206, 86, 0.2)",
          "rgba(75, 192, 192, 0.2)"
        ],
        "borderColor": [
          "rgba(255, 99, 132, 1)",
          "rgba(54, 162, 235, 1)",
          "rgba(255, 206, 86, 1)",
          "rgba(75, 192, 192, 1)"
        ],
        "borderWidth": 1
      }
    ]
  },
  "conversion_rates": {
    "registration_rate": 100,
    "profile_completion_rate": 75,
    "transaction_rate": 40
  },
  "start_date": "2024-07-30",
  "end_date": "2025-07-30"
}
```

### 6. Dashboard Summary

Get a summary of referral metrics for a dashboard view.

**URL:** `admin/metrics/dashboard-summary`

**Method:** `GET`

**Parameters:** None

**Response:**

```json
{
  "summary": {
    "today": {
      "count": 5,
      "change": 25,
      "comparison": "yesterday"
    },
    "this_week": {
      "count": 25,
      "change": 10.5,
      "comparison": "last week"
    },
    "this_month": {
      "count": 85,
      "change": 15.75,
      "comparison": "last month"
    },
    "total": 1250
  },
  "source_distribution": {
    "by_employee": {
      "count": 750,
      "percentage": 60
    },
    "by_agent": {
      "count": 375,
      "percentage": 30
    },
    "by_admin": {
      "count": 125,
      "percentage": 10
    }
  }
}
```

## Integration with Vue Charts

Here's an example of how to use these endpoints with Vue and Chart.js:

### Example: Referrals Over Time Chart

```vue
<template>
  <div>
    <h2>Referrals Over Time</h2>
    <div class="chart-container">
      <canvas ref="referralsChart"></canvas>
    </div>
    <div class="filters">
      <select v-model="period" @change="fetchData">
        <option value="daily">Daily</option>
        <option value="weekly">Weekly</option>
        <option value="monthly">Monthly</option>
      </select>
      <input type="date" v-model="startDate" @change="fetchData">
      <input type="date" v-model="endDate" @change="fetchData">
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import Chart from 'chart.js/auto';

export default {
  data() {
    return {
      period: 'monthly',
      startDate: this.getDefaultStartDate(),
      endDate: this.getDefaultEndDate(),
      chart: null
    };
  },
  mounted() {
    this.fetchData();
  },
  methods: {
    getDefaultStartDate() {
      const date = new Date();
      date.setFullYear(date.getFullYear() - 1);
      return date.toISOString().split('T')[0];
    },
    getDefaultEndDate() {
      return new Date().toISOString().split('T')[0];
    },
    async fetchData() {
      try {
        const response = await axios.get('/api/v1/dashboard/admin/metrics/referrals-over-time', {
          params: {
            period: this.period,
            start_date: this.startDate,
            end_date: this.endDate
          }
        });
        
        this.renderChart(response.data.chart_data);
      } catch (error) {
        console.error('Error fetching referrals data:', error);
      }
    },
    renderChart(chartData) {
      const ctx = this.$refs.referralsChart.getContext('2d');
      
      // Destroy previous chart if it exists
      if (this.chart) {
        this.chart.destroy();
      }
      
      this.chart = new Chart(ctx, {
        type: chartData.type,
        data: {
          labels: chartData.labels,
          datasets: chartData.datasets
        },
        options: {
          responsive: true,
          maintainAspectRatio: false
        }
      });
    }
  }
};
</script>

<style scoped>
.chart-container {
  height: 400px;
  margin-bottom: 20px;
}
.filters {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
}
</style>
```

### Example: Referrals By Source Pie Chart

```vue
<template>
  <div>
    <h2>Referrals By Source</h2>
    <div class="chart-container">
      <canvas ref="sourceChart"></canvas>
    </div>
    <div class="filters">
      <input type="date" v-model="startDate" @change="fetchData">
      <input type="date" v-model="endDate" @change="fetchData">
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import Chart from 'chart.js/auto';

export default {
  data() {
    return {
      startDate: this.getDefaultStartDate(),
      endDate: this.getDefaultEndDate(),
      chart: null
    };
  },
  mounted() {
    this.fetchData();
  },
  methods: {
    getDefaultStartDate() {
      const date = new Date();
      date.setFullYear(date.getFullYear() - 1);
      return date.toISOString().split('T')[0];
    },
    getDefaultEndDate() {
      return new Date().toISOString().split('T')[0];
    },
    async fetchData() {
      try {
        const response = await axios.get('/api/v1/dashboard/admin/metrics/referrals-by-source', {
          params: {
            start_date: this.startDate,
            end_date: this.endDate
          }
        });
        
        this.renderChart(response.data.chart_data);
      } catch (error) {
        console.error('Error fetching referrals data:', error);
      }
    },
    renderChart(chartData) {
      const ctx = this.$refs.sourceChart.getContext('2d');
      
      // Destroy previous chart if it exists
      if (this.chart) {
        this.chart.destroy();
      }
      
      this.chart = new Chart(ctx, {
        type: chartData.type,
        data: {
          labels: chartData.labels,
          datasets: chartData.datasets
        },
        options: {
          responsive: true,
          maintainAspectRatio: false
        }
      });
    }
  }
};
</script>

<style scoped>
.chart-container {
  height: 400px;
  margin-bottom: 20px;
}
.filters {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
}
</style>
```

## Notes

1. All endpoints require admin privileges. Non-admin users will receive a 403 Forbidden response.
2. The response format is designed to be directly compatible with Chart.js, a popular charting library for Vue.js.
3. For the funnel chart type, you may need to install an additional Chart.js plugin like "chartjs-chart-funnel".
4. The conversion metrics endpoint uses placeholder data for some metrics. You may need to adjust the implementation based on your specific business logic for what constitutes a "conversion".
5. All date parameters should be in the format YYYY-MM-DD.

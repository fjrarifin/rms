# 03 - ERD DATABASE DESIGN

## Request Management Platform

Version: 1.0

Stack:

* Laravel 12
* MySQL
* Redis
* Vue.js
* Multi Tenant (Shared Database)

---

# 1. Database Philosophy

Sistem tidak dibangun sebagai Ticketing System.

Sistem dibangun sebagai Request Management Platform.

Semua proses bisnis dianggap sebagai Request.

Contoh:

* IT Support
* Maintenance
* Purchase Request
* Leave Request
* Reimbursement
* Asset Request

Menggunakan engine yang sama.

---

# 2. Multi Tenant Strategy

Menggunakan:

Shared Database
Shared Schema

Setiap tabel memiliki:

```sql
tenant_id
```

untuk memisahkan data antar perusahaan.

---

# 3. Master Tables

## tenants

| Field      | Type         |
| ---------- | ------------ |
| id         | bigint       |
| name       | varchar(255) |
| code       | varchar(50)  |
| domain     | varchar(255) |
| status     | boolean      |
| created_at | timestamp    |
| updated_at | timestamp    |

---

## departments

| Field       | Type         |
| ----------- | ------------ |
| id          | bigint       |
| tenant_id   | bigint       |
| name        | varchar(100) |
| description | text         |

---

## roles

| Field     | Type         |
| --------- | ------------ |
| id        | bigint       |
| tenant_id | bigint       |
| name      | varchar(100) |

---

## users

| Field         | Type         |
| ------------- | ------------ |
| id            | bigint       |
| tenant_id     | bigint       |
| department_id | bigint       |
| role_id       | bigint       |
| employee_no   | varchar(50)  |
| name          | varchar(255) |
| email         | varchar(255) |
| password      | varchar(255) |
| status        | varchar(20)  |
| created_at    | timestamp    |
| updated_at    | timestamp    |

---

# 4. Permission Module

## permissions

| Field | Type         |
| ----- | ------------ |
| id    | bigint       |
| code  | varchar(100) |
| name  | varchar(255) |

Example:

```text
request.create
request.view
request.assign
request.approve
request.close
```

---

## role_permissions

| Field         |
| ------------- |
| role_id       |
| permission_id |

---

# 5. Request Module

## request_types

| Field       | Type         |
| ----------- | ------------ |
| id          | bigint       |
| tenant_id   | bigint       |
| workflow_id | bigint       |
| code        | varchar(20)  |
| name        | varchar(255) |
| description | text         |
| is_active   | boolean      |

Example:

```text
IT
PR
MR
HR
RB
```

---

## request_priorities

| Field     | Type        |
| --------- | ----------- |
| id        | bigint      |
| tenant_id | bigint      |
| name      | varchar(50) |
| level     | integer     |
| color     | varchar(20) |

---

## request_statuses

| Field     | Type         |
| --------- | ------------ |
| id        | bigint       |
| tenant_id | bigint       |
| code      | varchar(50)  |
| name      | varchar(100) |

---

## requests

| Field           | Type         |
| --------------- | ------------ |
| id              | bigint       |
| tenant_id       | bigint       |
| request_no      | varchar(50)  |
| request_type_id | bigint       |
| status_id       | bigint       |
| priority_id     | bigint       |
| requester_id    | bigint       |
| subject         | varchar(255) |
| description     | text         |
| due_date        | timestamp    |
| closed_at       | timestamp    |
| created_at      | timestamp    |
| updated_at      | timestamp    |

Index:

```sql
tenant_id
request_no
status_id
request_type_id
requester_id
```

---

## request_assignments

Riwayat assignment.

| Field       |
| ----------- |
| id          |
| request_id  |
| assigned_to |
| assigned_by |
| assigned_at |
| ended_at    |

---

## request_comments

| Field       |
| ----------- |
| id          |
| request_id  |
| user_id     |
| comment     |
| is_internal |

---

## request_attachments

| Field       |
| ----------- |
| id          |
| request_id  |
| uploaded_by |
| file_name   |
| file_path   |

---

## request_histories

Audit perubahan request.

| Field      |
| ---------- |
| id         |
| request_id |
| action     |
| old_value  |
| new_value  |
| created_by |
| created_at |

---

# 6. Workflow Engine

## workflows

| Field       |
| ----------- |
| id          |
| tenant_id   |
| name        |
| description |

---

## workflow_steps

| Field       |
| ----------- |
| id          |
| workflow_id |
| name        |
| sequence    |

Example:

```text
Draft
Approval
Assigned
In Progress
Done
Closed
```

---

## workflow_transitions

| Field        |
| ------------ |
| id           |
| workflow_id  |
| from_step_id |
| to_step_id   |
| role_id      |

---

# 7. Approval Engine

## approval_templates

| Field           |
| --------------- |
| id              |
| tenant_id       |
| request_type_id |
| name            |

---

## approval_template_steps

| Field                |
| -------------------- |
| id                   |
| approval_template_id |
| level                |
| role_id              |

---

## approvals

| Field       |
| ----------- |
| id          |
| request_id  |
| approver_id |
| level       |
| status      |
| remarks     |
| approved_at |

---

# 8. SLA Engine

## sla_policies

| Field              |
| ------------------ |
| id                 |
| request_type_id    |
| priority_id        |
| response_minutes   |
| resolution_minutes |

---

# 9. Notification Engine

## notifications

| Field   |
| ------- |
| id      |
| user_id |
| title   |
| body    |
| is_read |

---

# 10. Audit Trail

## audit_logs

| Field      |
| ---------- |
| id         |
| tenant_id  |
| user_id    |
| module     |
| action     |
| old_data   |
| new_data   |
| ip_address |
| created_at |

---

# ERD Summary

```text
Tenant
 ├── Users
 ├── Departments
 ├── Roles
 │
 ├── Request Types
 │
 ├── Requests
 │    ├── Assignments
 │    ├── Comments
 │    ├── Attachments
 │    └── Histories
 │
 ├── Workflows
 │    ├── Steps
 │    └── Transitions
 │
 ├── Approval Templates
 │
 ├── SLA Policies
 │
 └── Notifications
```

# SSO 平台 — 第三阶段：完善与运营

**目标：** 生产级完善，包括 Token 撤销、审计日志、会话管理、密码策略

---

### 任务 1：Token 黑名单与撤销机制

**文件：**
- 创建：`app/Services/TokenBlacklistService.php`
- 修改：`app/Http/Controllers/Api/V1/TokenController.php` — 增加撤销端点
- 修改：`routes/web.php` — 增加撤销路由

- [ ] **步骤 1：创建 TokenBlacklistService（使用 cache 存储黑名单）**
- [ ] **步骤 2：在 TokenController 中增加 revoke 端点**
- [ ] **步骤 3：在 TokenService validateToken 中检查黑名单**
- [ ] **步骤 4：管理员后台一键撤销用户所有 Token**

### 任务 2：审计日志

**文件：**
- 创建：`app/Models/AuditLog.php`
- 创建：`database/migrations/create_audit_logs_table.php`
- 创建：`app/Services/AuditService.php`
- 创建：`app/Http/Controllers/Admin/AuditController.php`
- 创建：`resources/views/admin/audit/index.blade.php`

- [ ] **步骤 1：创建 audit_logs 表迁移**
- [ ] **步骤 2：创建 AuditLog Model**
- [ ] **步骤 3：创建 AuditService（记录登录、Token 颁发、权限变更）**
- [ ] **步骤 4：在关键操作处植入审计记录**
- [ ] **步骤 5：审计日志查看页面**

### 任务 3：会话管理

**文件：**
- 创建：`app/Http/Controllers/Admin/SessionController.php`
- 创建：`resources/views/admin/sessions/index.blade.php`

- [ ] **步骤 1：创建 SessionController（查看活跃会话）**
- [ ] **步骤 2：创建会话列表视图**
- [ ] **步骤 3：实现强制下线功能**

### 任务 4：密码策略

**文件：**
- 创建：`app/Rules/StrongPassword.php`
- 修改：`app/Http/Controllers/AuthController.php`
- 修改：`config/sso.php`

- [ ] **步骤 1：创建密码强度校验规则**
- [ ] **步骤 2：注册时应用密码策略**
- [ ] **步骤 3：管理员后台配置密码策略**

### 任务 5：管理员仪表盘增强

**文件：**
- 修改：`resources/views/admin/dashboard.blade.php`

- [ ] **步骤 1：增加在线用户数、Token 颁发统计、审计日志摘要**

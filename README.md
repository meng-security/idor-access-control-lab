IDOR Access Control Lab

一个用于学习和演示 IDOR（Insecure Direct Object Reference，不安全直接对象引用）/ 水平越权漏洞的本地 PHP 靶场项目。

本项目包含漏洞复现页面、修复后页面、数据库初始化脚本、完整测试报告与截图证据。

项目说明

本项目仅用于本地自建或明确授权的测试环境。

靶场模拟两个普通用户：

alice
bob

每名用户各自拥有一条模拟个人资料和订单信息。

漏洞页面中，Alice 登录后可以通过修改 URL 中的 id 参数访问 Bob 的资料，用于演示典型的水平越权问题。

修复页面中，服务端会同时校验当前登录用户身份和目标资源归属关系，未授权访问会返回 403 Forbidden 提示。

项目结构
docs/：漏洞复现、修复与复测报告
screenshots/：测试过程截图证据
src/：PHP 靶场页面源码
database/idor_lab_db.sql：数据库表结构和模拟数据初始化脚本
src/db.example.php：数据库连接示例配置文件
环境要求
PHP 5.4 或更高版本
MySQL 5.7 或兼容数据库
Apache 或其他可运行 PHP 的 Web 服务环境

本项目最初在 phpStudy、Apache、PHP 与 MySQL 的本地环境中完成测试。

快速部署
创建本地 MySQL 数据库环境。
导入 database/idor_lab_db.sql，创建数据表并写入 Alice、Bob 的模拟数据。
将 src/db.example.php 复制一份并重命名为 src/db.php。
修改 src/db.php 中的数据库地址、用户名、密码和数据库名称。
将 src/ 中的 PHP 文件部署到本地 Web 服务目录。
访问 login.php，使用测试账号登录。

测试账号：

用户名：alice
密码：alice123
用户名：bob
密码：bob123
漏洞复现

以 Alice 身份登录后，正常访问自己的资料：

vulnerable_profile.php?id=1

随后将 URL 中的资源 ID 修改为：

vulnerable_profile.php?id=2

漏洞页面会返回 Bob 的模拟资料，说明服务端仅根据资源 ID 查询数据，未校验资料是否属于当前登录用户。

修复思路

修复前，资料查询仅按资源 ID 进行：

WHERE p.id = ?

修复后，查询条件同时校验资源 ID 和当前登录用户 ID：

WHERE p.id = ? AND p.user_id = ?

修复后，Alice 可以正常访问自己的资料，但访问 Bob 的资料时会收到无权限提示。

安全说明
本项目中的用户资料、订单信息和账号密码均为本地模拟数据。
明文密码仅用于教学靶场演示，真实业务系统必须使用安全密码哈希算法存储密码。
db.php 不应提交到 GitHub；请仅保留 db.example.php 作为公开示例配置。
# 💳 Wallet & Transactions API

## 🚀 Features

- 🔐 **Authentication with Sanctum**  
  All wallet operations are protected and require a valid login token.

- 📜 **Transaction History**  
  Users can view their wallet transactions with pagination support.

- 💰 **Deposit Money**  
  Users can deposit funds into their wallet balance.

- 💸 **Withdraw Money**  
  Users can withdraw funds if they have sufficient balance.

- ⚖️ **Balance Management**  
  Wallet balance is updated automatically on deposits and withdrawals.

- ⚡ **Validation with Form Requests**  
  Amount is validated to ensure it's numeric and greater than zero.

- 📧 **Email Notification (Job Queue)**  
  Background job sends email if the balance drops below a certain limit.

- 🗄️ **Queued Jobs**  
  Deposit/withdraw operations can trigger queued jobs for better performance.

- 🔎 **Clean API Routes**  
  Organized under `/wallet` prefix with `auth:sanctum` middleware.

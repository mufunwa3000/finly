# 💰 Finly

**Finly** is an AI-powered personal finance web application that helps users better understand their spending by transforming bank statements into structured financial data and enabling natural-language queries over their transactions.

Instead of manually searching through statements or spreadsheets, users can upload their bank statements, review extracted transactions, visualize spending patterns, and ask questions like:

> *"How much did I spend on groceries last month?"*

Finly is being developed as a **solo full-stack portfolio project** using HTML, CSS, JavaScript, PHP, MySQL, and the Claude API.

---

# 🚧 Project Status

**Current Stage:** Frontend Development

The current version of this repository contains the application's user interface, including responsive pages and user experience design.

Backend development, database integration, authentication, file processing, and AI functionality are currently in progress.

---

# 📖 Overview

Managing personal finances through traditional bank statements can be frustrating. Statements often contain inconsistent formatting, abbreviated merchant names, and large volumes of transactions that are difficult to search and understand.

Finly aims to solve this by converting uploaded bank statements into structured transaction data that users can explore through an intuitive dashboard and a conversational AI assistant.

Rather than requiring users to manually filter spreadsheets or understand SQL, Finly allows them to simply ask questions about their spending and receive answers based on their own financial data.

---

# ✨ Planned Features

## 👤 User Accounts

- Secure user registration
- Secure login
- Password hashing
- Session-based authentication

---

## 📄 Statement Upload

- Upload PDF bank statements
- Upload CSV bank statements
- Support multiple bank accounts
- Upload history

---

## 🤖 AI Transaction Extraction

- Extract transactions from uploaded statements
- Merchant name normalization
- Automatic spending categorization
- Confidence scoring
- Manual review for uncertain extractions

---

## 📊 Dashboard

Users will be able to view:

- Spending by category
- Spending over time
- Monthly summaries
- Recent transactions
- Account summaries

---

## 💬 AI Financial Assistant

Users will be able to ask questions such as:

- "How much did I spend on groceries in May?"
- "Which merchant did I spend the most money at?"
- "Show my restaurant spending this year."
- "How much did I spend on fuel last month?"

The AI will translate natural-language questions into secure SQL queries that retrieve information directly from the user's transaction history.

---

# 🛠️ Technology Stack

## Frontend

- HTML5
- CSS3
- JavaScript

## Backend *(In Development)*

- PHP
- MySQL

## Artificial Intelligence

- Claude API

---

# 🔐 Security

Finly is being designed with security as a core principle.

Planned security measures include:

- Password hashing using `password_hash()`
- Secure PHP sessions
- Session regeneration after login
- Parameterized SQL queries
- Validation of AI-generated SQL
- Read-only database access for AI queries
- Environment variables for API keys and database credentials
- File upload validation

---

# Motivation

Finly was created to explore the intersection of:

- Artificial Intelligence
- Personal Finance
- Full-Stack Web Development
- Database Systems
- Human-Computer Interaction
- Secure Software Engineering

The goal is to build a practical application that demonstrates both software engineering principles and modern AI integration.

---

# Future Enhancements

Future versions may include:

- Spending forecasts
- Subscription detection
- Budget recommendations
- Advanced analytics



These features are intentionally **out of scope for Version 1** to ensure the core functionality is implemented well before expanding the feature set.

---

# 👨‍💻 Author

**Mufunwa Mbulaheni**

Final-year Computer Science & Information Systems student at Rhodes University.

Finly is being developed independently as a portfolio project to demonstrate full-stack web development, AI integration, database design, and secure software engineering practices.

---

# 📄 License

This project is intended for educational and portfolio purposes.

© 2026 Mufunwa Mbulaheni
---
marp: true
theme: default
paginate: true
---

<style>
section.cover {
  background: linear-gradient(135deg, #f8fafc 0%, #e6edf5 100%);
  border-top: 12px solid #e5b341;
  color: #183b5b;
  text-align: center;
}

section.cover h1 {
  color: #183b5b;
  font-size: 1.55em;
  line-height: 1.2;
  margin-bottom: 0.6em;
}

section.cover .cover-logos {
  align-items: center;
  display: flex;
  gap: 48px;
  justify-content: center;
  margin: 0 0 32px;
}

section.cover .cover-logos img {
  height: 90px;
  width: auto;
}

section.cover p {
  font-size: 0.9em;
  line-height: 1.6;
  margin: 0;
}
</style>

<!-- _class: cover -->

# Mini MVC Framework – Destination Guide Project

<div class="cover-logos">
  <img src="assets/ofppt-logo.png" alt="OFPPT logo" />
  <img src="assets/solicode-logo.png" alt="Solicode logo" />
</div>

**Student: MOUNIR LMAIMOUNI**  
**Supervisor: E-Sseraj Fouad**

---

## 1. Introduction

- Our project is called **Destination Guide**.
- It is a web application for discovering tourist destinations in Morocco.
- We want to organize our PHP code using a Mini MVC Framework.
- This framework separates the application into different layers.

---

## 2. Plan

- Introduction
- Problem
- Solution
- Project Structure
- MVC Components
- How the Components Interact
- Advantages
- Conclusion

---

## 3. Problem

- Writing all the code in one file makes the project difficult to manage.
- Business logic and HTML are mixed together.
- Code becomes difficult to maintain and update.
- Reusing code becomes harder.

---

## 4. Solution

- Build a Mini MVC Framework using PHP.
- Separate the application into different layers.
- Give each layer a specific responsibility.
- Organize the code to make it easier to maintain and develop.

---

## 5. Project Structure

```text
destination-guide/
│
├── public/
│   ├── index.php
│   └── assets/
│       ├── css/
│       ├── js/
│       └── images/
│
├── core/
│   └── Router.php
│
├── app/
│   ├── Controllers/
│   │   ├── DestinationController.php
│   │   └── UserController.php
│   │
│   ├── Models/
│   │   ├── Destination.php
│   │   └── User.php
│   │
│   ├── Services/
│   │   ├── DestinationService.php
│   │   └── UserService.php
│   │
│   └── Views/
│       ├── destinations/
│       └── users/
│
└── config/
    └── database.php
```

- **public:** Contains the application entry point and static files.
- **core:** Contains the Router.
- **Controllers:** Handle user requests.
- **Models:** Manage application data.
- **Services:** Contain business logic.
- **Views:** Display information to users.
- **config:** Contains database configuration.

---

## 6. MVC Components

### A. Model

- Represents the application's data.
- Communicates with the database.
- Performs data operations (Create, Read, Update, Delete).
- Example: `Destination.php`.

### B. View

- Represents the user interface.
- Displays information to users.
- Contains HTML and presentation code.
- Example: Displaying tourist destinations.

### C. Controller

- Receives requests from the Router.
- Coordinates the Model and Service.
- Selects the appropriate View.
- Example: `DestinationController.php`.

### D. Service

- Contains the business logic.
- Processes application operations.
- Coordinates data operations when needed.
- Example: `DestinationService.php`.

### E. Router

- Receives incoming requests.
- Matches the URL with the correct route.
- Directs the request to the appropriate Controller.
- Example: `/destinations`.

---

## 7. How the Components Interact

**Example: Displaying all destinations**

```text
Request:
User → Router (/destinations) → Controller → Service → Model → Database

Response:
Database → Model → Service → Controller → View → User
```

---

## 8. Advantages

- **Organization:** Each layer has a specific responsibility.
- **Maintainability:** Code is easier to update.
- **Reusability:** Components can be reused.
- **Scalability:** New features can be added easily.
- **Separation of Concerns:** Each part handles a different task.

---

## 9. Conclusion

- The Mini MVC Framework helps us organize our Destination Guide project.
- Each layer has a clear responsibility.
- The layers work together to process user requests.
- This architecture makes the application easier to maintain, test, and develop.
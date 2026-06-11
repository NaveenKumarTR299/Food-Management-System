
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f2f2f2;
    color: #333;
}

/* =========================
   NAVBAR
========================= */
.navbar {
    background: #1a237e;
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.navbar a {
    color: white;
    text-decoration: none;
    margin: 0 15px;
    font-weight: bold;
}

.navbar a:hover {
    color: #ffeb3b;
}

/* =========================
   BUTTONS
========================= */
.btn {
    background: #1a73e8;
    padding: 10px 18px;
    border: none;
    border-radius: 8px;
    color: white;
    font-weight: bold;
    cursor: pointer;
    text-decoration: none;
}

.btn:hover {
    background: #0f5bb5;
}

.btn-danger {
    background: red;
}

.btn-success {
    background: green;
}

/* =========================
   FORMS
========================= */
input, textarea, select {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 8px;
}

form {
    width: 500px;
    background: white;
    margin: 40px auto;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 0 12px rgba(0,0,0,0.1);
}

/* =========================
   CARDS
========================= */
.card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    margin: 20px;
}

/* =========================
   TABLES
========================= */
table {
    width: 90%;
    background: white;
    margin: auto;
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 10px;
}

table th {
    background: #1a237e;
    color: white;
    padding: 12px;
}

table td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

/* =========================
   CONTAINER
========================= */
.container {
    width: 90%;
    margin: auto;
    padding: 25px;
}

/* =========================
   FOOTER
========================= */
.footer {
    background: #1a237e;
    padding: 15px;
    text-align: center;
    color: white;
    margin-top: 40px;
}

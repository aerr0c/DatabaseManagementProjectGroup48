const db = require('../db/connection');

const getAllCustomers = async (req, res) => {
  const [rows] = await db.query('SELECT Customer_ID, Customer_Name, Customer_State FROM Customers');
  res.json(rows);
};

const getCustomerById = async (req, res) => {
  const [rows] = await db.query('SELECT * FROM Customers WHERE Customer_ID = ?', [req.params.id]);
  if (!rows.length) return res.status(404).json({ error: 'Customer not found' });
  res.json(rows[0]);
};

const getCustomersPerState = async (req, res) => {
  const [rows] = await db.query(`
    SELECT Customer_State, COUNT(*) AS Customers_Per_State
    FROM Customers
    GROUP BY Customer_State
  `);
  res.json(rows);
};

const getCustomersWithNoOrders = async (req, res) => {
  const [rows] = await db.query(`
    SELECT Customer_Name
    FROM Customers
    WHERE Customer_ID NOT IN (SELECT DISTINCT Customer_ID FROM Orders)
  `);
  res.json(rows);
};

module.exports = { getAllCustomers, getCustomerById, getCustomersPerState, getCustomersWithNoOrders };
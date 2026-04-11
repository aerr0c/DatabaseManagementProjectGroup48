const db = require('../db/connection');

const getAllOrders = async (req, res) => {
  const [rows] = await db.query(`
    SELECT o.Order_ID, c.Customer_Name, o.Order_Total, o.Order_Status
    FROM Orders o
    JOIN Customers c ON o.Customer_ID = c.Customer_ID
  `);
  res.json(rows);
};

const updateOrderStatus = async (req, res) => {
  const { status } = req.body;
  await db.query('UPDATE Orders SET Order_Status = ? WHERE Order_ID = ?', [status, req.params.id]);
  res.json({ message: 'Order status updated' });
};

module.exports = { getAllOrders, updateOrderStatus };
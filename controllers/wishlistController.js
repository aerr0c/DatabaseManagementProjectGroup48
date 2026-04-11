const db = require('../db/connection');

const getWishlist = async (req, res) => {
  const [rows] = await db.query('SELECT * FROM Wishlist_View WHERE Customer_ID = ?', [req.params.customerId]);
  res.json(rows);
};

const deleteWishlistItem = async (req, res) => {
  await db.query('DELETE FROM Wishlist WHERE Wishlist_ID = ?', [req.params.id]);
  res.json({ message: 'Wishlist item deleted' });
};

module.exports = { getWishlist, deleteWishlistItem };
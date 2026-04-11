const db = require('../db/connection');

const getAllGames = async (req, res) => {
  const [rows] = await db.query('SELECT * FROM Physical_Games ORDER BY Game_Price ASC');
  res.json(rows);
};

module.exports = { getAllGames };
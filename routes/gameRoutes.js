const router = require('express').Router();
const { getAllGames } = require('../controllers/gameController');
router.get('/', getAllGames);
module.exports = router;
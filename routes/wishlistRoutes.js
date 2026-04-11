const router = require('express').Router();
const { getWishlist } = require('../controllers/wishlistcontroller');
const { deleteWishlistItem } = require('../controllers/wishlistcontroller');


router.get('/:customerId', getWishlist);
router.delete('/:id', deleteWishlistItem);


module.exports = router;
require_once __DIR__ . '/dao/CategoryDAO.php';
require_once __DIR__ . '/dao/BrandDAO.php';
require_once __DIR__ . '/dao/ProductDAO.php';
require_once __DIR__ . '/dao/UserDAO.php';

$cats = (new CategoryDAO())->getAll();
$brands = (new BrandDAO())->getAll();
$products = (new ProductDAO())->getAll();
$users = (new UserDAO())->getAll();

header('Content-Type: text/plain; charset=utf-8');
echo "Categories: " . count($cats) . PHP_EOL;
echo "Brands: " . count($brands) . PHP_EOL;
echo "Products: " . count($products) . PHP_EOL;
echo "Users: " . count($users) . PHP_EOL;
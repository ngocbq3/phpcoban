<?php

$products = []; //mảng lưu sản phẩm

//hàm thêm mới sản phẩm vào mảng
function addProduct(&$products, $id, $name, $price)
{
    array_push($products, [
        'id' => $id,
        'name'  => $name,
        'price' => $price
    ]);
}

//Test
addProduct($products, 1, 'Iphone 15', 17000000);
addProduct($products, 2, 'Samsung Galaxy S25', 16500000);
addProduct($products, 3, 'Samsung Galaxy S26', 19500000);
addProduct($products, 4, 'Iphone 16', 21500000);
addProduct($products, 5, 'Xiaomi 16', 11500000);
addProduct($products, 6, 'Xiaomi 17', 21500000);

echo "<pre>";
print_r($products);

//Xóa sản phẩm theo id
$id = 2; //Xóa sản phẩm có id là 2

function deleteProduct(&$products, $id)
{
    foreach ($products as $key => $product) {
        //Tìm kiếm sản phẩm có id là $id ko, nếu có thì xóa sp đó
        if ($product['id'] == $id) {
            unset($products[$key]);
            break;
        }
    }

    //Sắp xếp lại giá trị cho mảng
    $products = array_values($products);
}
// Test
deleteProduct($products, $id);
print_r($products);

//Tìm sản phẩm theo tên
function findProductName(&$products, $name)
{
    foreach ($products as $product) {
        if ($product['name'] == $name) {
            return $product;
        }
    }
    return null;
}

//Test
$search_name = "Iphone 16";
$search_result = findProductName($products, $search_name);
if ($search_result) {
    print_r($search_result);
} else {
    echo "Không tìm thấy sản phẩm có tên: $search_name";
}

<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Size;
use App\Models\StockItem;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class ImportData extends Command
{
    protected $signature = 'import:data';
    protected $description = 'Импорт данных из Excel (размеры, пользователи, товары, остатки, заказы)';

    public function handle()
    {
        $this->info('Начинаем импорт данных...');

        $this->importSizes();
        $this->importUsers();
        $this->importProducts();
        $this->importStock();
        $this->importOrders();

        $this->info('✅ Импорт успешно завершен!');
    }

    private function readExcel($filename)
    {
        $file = base_path($filename);
        if (!file_exists($file)) {
            $this->error("Файл не найден: {$filename}");
            return [];
        }

        $spreadsheet = IOFactory::load($file);
        $worksheet = $spreadsheet->getActiveSheet();
        
        return $worksheet->toArray();
    }

    /**
     * Очистка строки от невидимых символов (пробелов, nbsp и т.д.)
     */
    private function cleanString($str)
    {
        if (is_null($str)) return '';
        // Удаляем неразрывные пробелы и другие спецсимволы, затем обрезаем обычные пробелы
        $str = str_replace(["\xc2\xa0", "\u{00A0}", "\t", "\n", "\r"], ' ', $str);
        return trim(preg_replace('/\s+/', ' ', $str));
    }

    private function importSizes()
    {
        $rows = $this->readExcel('Sizes_import.xlsx');
        if (empty($rows)) return;

        $count = 0;
        foreach (array_slice($rows, 1) as $row) {
            if (isset($row[0]) && is_numeric($row[0])) {
                Size::firstOrCreate(['value' => (float) $row[0]]);
                $count++;
            }
        }
        $this->info("Размеры импортированы (обработано строк: {$count})");
    }

    private function importUsers()
    {
        $rows = $this->readExcel('Users_import.xlsx');
        if (empty($rows)) return;

        $count = 0;
        foreach (array_slice($rows, 1) as $row) {
            if (empty($row[3])) continue;

            $role = match ($this->cleanString($row[4] ?? '')) {
                'Администратор' => 'admin',
                'Менеджер'      => 'manager',
                default         => 'user',
            };

            User::firstOrCreate(
                ['login' => $this->cleanString($row[3])],
                [
                    'surname'    => $this->cleanString($row[0] ?? ''),
                    'name'       => $this->cleanString($row[1] ?? ''),
                    'patronymic' => $this->cleanString($row[2] ?? ''),
                    'password'   => Hash::make('password'),
                    'role'       => $role,
                ]
            );
            $count++;
        }
        $this->info("Пользователи импортированы (обработано строк: {$count})");
    }

    private function importProducts()
    {
        $rows = $this->readExcel('Products_import.xlsx');
        if (empty($rows)) return;

        $count = 0;
        foreach (array_slice($rows, 1) as $row) {
            if (empty($row[3])) continue;

            $category = Category::firstOrCreate([
                'name'        => $this->cleanString($row[0] ?? 'Без категории'),
                'subcategory' => $this->cleanString($row[1] ?? 'Без подкатегории'),
            ]);

            Product::firstOrCreate(
                [
                    'name'         => $this->cleanString($row[3]),
                    'manufacturer' => $this->cleanString($row[4] ?? ''),
                ],
                [
                    'category_id' => $category->id,
                    'image'       => $this->cleanString($row[2] ?? ''),
                    'description' => $this->cleanString($row[5] ?? ''),
                    'composition' => $this->cleanString($row[6] ?? ''),
                    'price'       => (float) ($row[7] ?? 0),
                ]
            );
            $count++;
        }
        $this->info("Товары импортированы (обработано строк: {$count})");
    }

    private function importStock()
    {
        $rows = $this->readExcel('Stock_Items_import.xlsx');
        if (empty($rows)) return;

        $count = 0;
        foreach (array_slice($rows, 1) as $row) {
            if (empty($row[0])) continue;

            $rawName = $this->cleanString($row[0]);
            // Берем первые 20 символов для поиска (защита от разных хвостов)
            $searchName = mb_substr($rawName, 0, 20);

            $product = Product::where('name', 'like', $searchName . '%')
                ->where('manufacturer', $this->cleanString($row[1] ?? ''))
                ->first();
            
            $size = Size::where('value', (float) ($row[2] ?? 0))->first();

            if ($product && $size) {
                StockItem::firstOrCreate(
                    ['product_id' => $product->id, 'size_id' => $size->id],
                    ['quantity' => (int) ($row[3] ?? 0)]
                );
                $count++;
            } else {
                $this->warn("Не найдена связка для: {$rawName} / размер {$row[2]}");
            }
        }
        $this->info("Остатки на складе импортированы (обработано строк: {$count})");
    }

    private function importOrders()
    {
        $rows = $this->readExcel('Orders_import.xlsx');
        if (empty($rows)) return;

        $ordersData = [];

        foreach (array_slice($rows, 1) as $row) {
            if (empty($row[0])) continue;
            $orderNumber = (int) $row[0];

            if (!isset($ordersData[$orderNumber])) {
                $ordersData[$orderNumber] = [
                    'date'          => $row[1],
                    'customer_name' => $this->cleanString($row[2] ?? ''),
                    'items'         => []
                ];
            }

            $ordersData[$orderNumber]['items'][] = [
                'product_name' => $this->cleanString($row[4] ?? ''),
                'manufacturer' => $this->cleanString($row[5] ?? ''),
                'size'         => (float) ($row[6] ?? 0),
                'qty'          => (int) ($row[7] ?? 0),
                'price'        => (float) ($row[8] ?? 0),
            ];
        }

        $count = 0;
        foreach ($ordersData as $orderNumber => $data) {
            $nameParts = explode(' ', $data['customer_name']);
            $surname = $nameParts[0] ?? '';
            $name = $nameParts[1] ?? '';
            
            $user = User::where('surname', $surname)
                ->where('name', $name)
                ->first();

            $orderDate = now()->format('Y-m-d');
            if (is_numeric($data['date'])) {
                $orderDate = ExcelDate::excelToDateTimeObject($data['date'])->format('Y-m-d');
            } elseif (strtotime($data['date'])) {
                $orderDate = date('Y-m-d', strtotime($data['date']));
            }

            $total = array_sum(array_map(fn($i) => $i['qty'] * $i['price'], $data['items']));

            $order = Order::create([
                'user_id'       => $user ? $user->id : null,
                'customer_name' => $data['customer_name'],
                'order_date'    => $orderDate,
                'total_amount'  => $total,
            ]);

            foreach ($data['items'] as $item) {
                $searchName = mb_substr($item['product_name'], 0, 20);
                
                $product = Product::where('name', 'like', $searchName . '%')
                    ->where('manufacturer', $item['manufacturer'])
                    ->first();
                
                $size = Size::where('value', $item['size'])->first();
                $stockItem = null;

                if ($product && $size) {
                    $stockItem = StockItem::firstOrCreate(
                        ['product_id' => $product->id, 'size_id' => $size->id],
                        ['quantity' => 0]
                    );
                }

                if ($stockItem) {
                    OrderItem::create([
                        'order_id'      => $order->id,
                        'stock_item_id' => $stockItem->id,
                        'quantity'      => $item['qty'],
                        'price'         => $item['price'],
                    ]);
                } else {
                    $this->warn("Не найден товар для позиции заказа: {$item['product_name']} / {$item['size']}");
                }
            }
            $count++;
        }
        $this->info("Заказы импортированы (создано заказов: {$count})");
    }
}
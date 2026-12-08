<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\EmployeeAttendance;
use App\Models\OperationalExpense;
use App\Models\Product;
use App\Models\ProductSerial;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ErpDemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // =========================================================
            // 1. HR & USERS (Staf Operasional Toko Komputer di Bali)
            // =========================================================
            $staffData = [
                [
                    'username' => 'admin',
                    'employee_code' => 'EMP-001',
                    'full_name' => 'I Made Wirawan',
                    'role_code' => 'ADMIN',
                    'position' => 'System & IT Administrator',
                    'phone' => '081236110001',
                    'base_salary' => 4500000,
                    'commission_rate' => 0,
                ],
                [
                    'username' => 'manager',
                    'employee_code' => 'EMP-002',
                    'full_name' => 'Ni Luh Putu Sari Dewi',
                    'role_code' => 'MANAGER',
                    'position' => 'Store & Operational Manager',
                    'phone' => '081236110002',
                    'base_salary' => 5500000,
                    'commission_rate' => 1.5,
                ],
                [
                    'username' => 'kasir1',
                    'employee_code' => 'EMP-003',
                    'full_name' => 'Kadek Ayu Lestari',
                    'role_code' => 'KASIR',
                    'position' => 'Senior Sales & Kasir POS',
                    'phone' => '081236110003',
                    'base_salary' => 3200000,
                    'commission_rate' => 2.0,
                ],
                [
                    'username' => 'teknisi1',
                    'employee_code' => 'EMP-004',
                    'full_name' => 'I Putu Gede Pratama',
                    'role_code' => 'TEKNISI',
                    'position' => 'Lead Hardware & Laptop Technician',
                    'phone' => '081236110004',
                    'base_salary' => 3600000,
                    'commission_rate' => 10.0,
                ],
                [
                    'username' => 'gudang1',
                    'employee_code' => 'EMP-005',
                    'full_name' => 'Komang Agus Saputra',
                    'role_code' => 'GUDANG',
                    'position' => 'Inventory & Procurement Staff',
                    'phone' => '081236110005',
                    'base_salary' => 3100000,
                    'commission_rate' => 0.5,
                ],
            ];

            $users = [];
            foreach ($staffData as $s) {
                $users[$s['username']] = User::updateOrCreate(
                    ['username' => $s['username']],
                    [
                        'employee_code' => $s['employee_code'],
                        'full_name' => $s['full_name'],
                        'password' => Hash::make('password123'),
                        'role_code' => $s['role_code'],
                        'position' => $s['position'],
                        'phone' => $s['phone'],
                        'base_salary' => $s['base_salary'],
                        'commission_rate' => $s['commission_rate'],
                        'join_date' => now()->subMonths(8)->toDateString(),
                        'is_active' => true,
                    ]
                );

                EmployeeAttendance::firstOrCreate(
                    [
                        'user_id' => $users[$s['username']]->user_id,
                        'attendance_date' => today()->toDateString(),
                    ],
                    [
                        'clock_in' => '08:30:00',
                        'status' => 'Hadir',
                        'notes' => 'Shift Pagi Toko Denpasar / Singaraja',
                    ]
                );
            }

            // =========================================================
            // 2. SUPPLIERS (Distributor Resmi Hardware & IT Indonesia)
            // =========================================================
            $suppliers = [
                Supplier::firstOrCreate(
                    ['supplier_name' => 'PT Synnex Metrodata Indonesia'],
                    [
                        'phone' => '021-29345800',
                        'address' => 'APL Tower Lt. 42, Jl. Letjen S. Parman Kav. 28, Jakarta Barat (PIC: Budi Santoso - Bali-Nusra)',
                    ]
                ),
                Supplier::firstOrCreate(
                    ['supplier_name' => 'PT Astrindo Senayasa'],
                    [
                        'phone' => '021-6121330',
                        'address' => 'Mangga Dua Mall Lt. 4 No. A142, Jakarta Pusat (PIC: Hendra Wijaya - ASUS ROG, WD, Corsair)',
                    ]
                ),
                Supplier::firstOrCreate(
                    ['supplier_name' => 'PT Nusantara Jaya Teknologi (NJT)'],
                    [
                        'phone' => '021-6018210',
                        'address' => 'Komplek Ruko Mangga Dua Square Blok F, Jakarta Utara (PIC: Rina Kartika - MSI, Gigabyte, AMD)',
                    ]
                ),
                Supplier::firstOrCreate(
                    ['supplier_name' => 'PT Datascrip'],
                    [
                        'phone' => '0361-234567',
                        'address' => 'Jl. Teuku Umar No. 188, Dauh Puri Kauh, Denpasar Barat, Bali (PIC: I Wayan Suardana)',
                    ]
                ),
                Supplier::firstOrCreate(
                    ['supplier_name' => 'PT Surya Candra'],
                    [
                        'phone' => '021-62301888',
                        'address' => 'Harco Mangga Dua Blok B Lt. 3, Jakarta Pusat (PIC: Dewi Anggraini - Logitech, Seagate)',
                    ]
                ),
            ];

            // =========================================================
            // 3. CATEGORIES & MASTER PRODUK LENGKAP + SERIAL NUMBERS (MM)
            // =========================================================
            $catLaptop = Category::firstOrCreate(['category_name' => 'Laptop & Ultrabook']);
            $catCpu = Category::firstOrCreate(['category_name' => 'Processor (CPU)']);
            $catMobo = Category::firstOrCreate(['category_name' => 'Motherboard']);
            $catGpu = Category::firstOrCreate(['category_name' => 'VGA / Graphics Card']);
            $catRam = Category::firstOrCreate(['category_name' => 'RAM / Memory']);
            $catStorage = Category::firstOrCreate(['category_name' => 'SSD & Storage']);
            $catPsu = Category::firstOrCreate(['category_name' => 'Power Supply (PSU)']);
            $catCaseCooler = Category::firstOrCreate(['category_name' => 'Casing & CPU Cooler']);
            $catPeripheral = Category::firstOrCreate(['category_name' => 'Monitor & Periferal']);

            $catalog = [
                // --- LAPTOP ---
                [
                    'category_id' => $catLaptop->category_id,
                    'product_code' => 'LTP-ASUS-FX507',
                    'product_name' => 'ASUS TUF Gaming F15 FX507ZC4 (Intel Core i5-12500H / 16GB / 512GB SSD / RTX 3050)',
                    'buy_price' => 11200000,
                    'sell_price' => 12650000,
                    'min_stock' => 2,
                    'has_sn' => true,
                    'serials' => ['R4NRCX09812415A', 'R4NRCX09812416B', 'R4NRCX09812417C'],
                ],
                [
                    'category_id' => $catLaptop->category_id,
                    'product_code' => 'LTP-LNV-LOQ15',
                    'product_name' => 'Lenovo LOQ 15IAX9 (Intel Core i5-12450HX / 12GB / 512GB SSD / RTX 3050 6GB)',
                    'buy_price' => 11500000,
                    'sell_price' => 12990000,
                    'min_stock' => 2,
                    'has_sn' => true,
                    'serials' => ['MP2K9X81LNV01', 'MP2K9X81LNV02'],
                ],
                [
                    'category_id' => $catLaptop->category_id,
                    'product_code' => 'LTP-ACER-AL14',
                    'product_name' => 'Acer Aspire Lite 14 AL14-51M (Intel Core i5-1235U / 8GB / 512GB SSD / WUXGA IPS)',
                    'buy_price' => 6850000,
                    'sell_price' => 7799000,
                    'min_stock' => 2,
                    'has_sn' => true,
                    'serials' => ['NXKS2SN00142101', 'NXKS2SN00142102', 'NXKS2SN00142103'],
                ],

                // --- PROCESSOR ---
                [
                    'category_id' => $catCpu->category_id,
                    'product_code' => 'CPU-INT-12400F',
                    'product_name' => 'Intel Core i5-12400F Box (6-Core / 12-Thread / Up to 4.4GHz / LGA1700)',
                    'buy_price' => 1650000,
                    'sell_price' => 1950000,
                    'min_stock' => 3,
                    'has_sn' => true,
                    'serials' => ['U241L91200411', 'U241L91200412', 'U241L91200413', 'U241L91200414'],
                ],
                [
                    'category_id' => $catCpu->category_id,
                    'product_code' => 'CPU-AMD-5600',
                    'product_name' => 'AMD Ryzen 5 5600 Box (6-Core / 12-Thread / 3.5GHz-4.4GHz / Socket AM4)',
                    'buy_price' => 1620000,
                    'sell_price' => 1920000,
                    'min_stock' => 3,
                    'has_sn' => true,
                    'serials' => ['9KL88210R55601', '9KL88210R55602', '9KL88210R55603'],
                ],
                [
                    'category_id' => $catCpu->category_id,
                    'product_code' => 'CPU-AMD-7500F',
                    'product_name' => 'AMD Ryzen 5 7500F Tray + Fan (6-Core / 12-Thread / Up to 5.0GHz / Socket AM5)',
                    'buy_price' => 2350000,
                    'sell_price' => 2750000,
                    'min_stock' => 2,
                    'has_sn' => true,
                    'serials' => ['9MN7500F240801', '9MN7500F240802'],
                ],

                // --- MOTHERBOARD ---
                [
                    'category_id' => $catMobo->category_id,
                    'product_code' => 'MB-ASUS-B760M',
                    'product_name' => 'ASUS PRIME B760M-A WIFI D4 (LGA1700 / DDR4 / Dual M.2 / Wi-Fi 6)',
                    'buy_price' => 2150000,
                    'sell_price' => 2550000,
                    'min_stock' => 2,
                    'has_sn' => true,
                    'serials' => ['R7M0KC0451129A', 'R7M0KC0451130B', 'R7M0KC0451131C'],
                ],
                [
                    'category_id' => $catMobo->category_id,
                    'product_code' => 'MB-MSI-B550M',
                    'product_name' => 'MSI B550M PRO-VDH WIFI (Socket AM4 / DDR4 / PCIe 4.0 / Wi-Fi AC)',
                    'buy_price' => 1720000,
                    'sell_price' => 2050000,
                    'min_stock' => 2,
                    'has_sn' => true,
                    'serials' => ['601-7C95-210B2401', '601-7C95-210B2402', '601-7C95-210B2403'],
                ],

                // --- VGA / GRAPHICS CARD ---
                [
                    'category_id' => $catGpu->category_id,
                    'product_code' => 'VGA-MSI-4060',
                    'product_name' => 'MSI GeForce RTX 4060 VENTUS 2X BLACK 8G OC GDDR6',
                    'buy_price' => 4650000,
                    'sell_price' => 5250000,
                    'min_stock' => 2,
                    'has_sn' => true,
                    'serials' => ['602-V516-40SB24090012', '602-V516-40SB24090013', '602-V516-40SB24090014'],
                ],
                [
                    'category_id' => $catGpu->category_id,
                    'product_code' => 'VGA-GB-RX6600',
                    'product_name' => 'Gigabyte Radeon RX 6600 EAGLE 8G GDDR6 Triple Fan',
                    'buy_price' => 3150000,
                    'sell_price' => 3650000,
                    'min_stock' => 2,
                    'has_sn' => true,
                    'serials' => ['SN243141089201', 'SN243141089202'],
                ],

                // --- RAM / MEMORY ---
                [
                    'category_id' => $catRam->category_id,
                    'product_code' => 'RAM-CRS-16GB-D4',
                    'product_name' => 'Corsair Vengeance LPX 16GB (2x8GB) DDR4 3200MHz C16 Black',
                    'buy_price' => 580000,
                    'sell_price' => 720000,
                    'min_stock' => 5,
                    'has_sn' => false,
                ],
                [
                    'category_id' => $catRam->category_id,
                    'product_code' => 'RAM-KGS-32GB-D5',
                    'product_name' => 'Kingston FURY Beast 32GB (2x16GB) DDR5 5600MT/s CL36',
                    'buy_price' => 1580000,
                    'sell_price' => 1890000,
                    'min_stock' => 3,
                    'has_sn' => false,
                ],

                // --- SSD & STORAGE ---
                [
                    'category_id' => $catStorage->category_id,
                    'product_code' => 'SSD-WD-SN580-1TB',
                    'product_name' => 'WD Blue SN580 NVMe PCIe Gen4 x4 M.2 2280 SSD 1TB',
                    'buy_price' => 920000,
                    'sell_price' => 1150000,
                    'min_stock' => 5,
                    'has_sn' => true,
                    'serials' => ['WDS100T3B0E-241101', 'WDS100T3B0E-241102', 'WDS100T3B0E-241103', 'WDS100T3B0E-241104'],
                ],
                [
                    'category_id' => $catStorage->category_id,
                    'product_code' => 'SSD-SAM-990EVO-1TB',
                    'product_name' => 'Samsung 990 EVO NVMe M.2 PCIe 4.0 / 5.0 SSD 1TB',
                    'buy_price' => 1280000,
                    'sell_price' => 1550000,
                    'min_stock' => 3,
                    'has_sn' => true,
                    'serials' => ['S7M5NJ0X411901', 'S7M5NJ0X411902', 'S7M5NJ0X411903'],
                ],
                [
                    'category_id' => $catStorage->category_id,
                    'product_code' => 'SSD-ADATA-SU650-512',
                    'product_name' => 'ADATA SU650 512GB SATA III 2.5 Inch Internal SSD (Upgrade Laptop)',
                    'buy_price' => 420000,
                    'sell_price' => 540000,
                    'min_stock' => 6,
                    'has_sn' => false,
                ],

                // --- POWER SUPPLY ---
                [
                    'category_id' => $catPsu->category_id,
                    'product_code' => 'PSU-CM-MWE650',
                    'product_name' => 'Cooler Master MWE Bronze 650W V2 80+ Bronze Non-Modular',
                    'buy_price' => 760000,
                    'sell_price' => 925000,
                    'min_stock' => 3,
                    'has_sn' => true,
                    'serials' => ['MPE6501ACAAB2401', 'MPE6501ACAAB2402', 'MPE6501ACAAB2403'],
                ],
                [
                    'category_id' => $catPsu->category_id,
                    'product_code' => 'PSU-MSI-A750GL',
                    'product_name' => 'MSI MAG A750GL PCIE5 750W 80+ Gold Full Modular ATX 3.0',
                    'buy_price' => 1320000,
                    'sell_price' => 1590000,
                    'min_stock' => 2,
                    'has_sn' => true,
                    'serials' => ['306-7ZP8B11-CE02401', '306-7ZP8B11-CE02402'],
                ],

                // --- CASING & COOLER ---
                [
                    'category_id' => $catCaseCooler->category_id,
                    'product_code' => 'CAS-MNT-AIR100',
                    'product_name' => 'Montech AIR 100 ARGB Micro-ATX Gaming Case (Include 4x ARGB Fan) Black',
                    'buy_price' => 690000,
                    'sell_price' => 850000,
                    'min_stock' => 3,
                    'has_sn' => false,
                ],
                [
                    'category_id' => $catCaseCooler->category_id,
                    'product_code' => 'CLR-DPC-AK400',
                    'product_name' => 'DeepCool AK400 Zero Dark Plus Dual Fan CPU Air Cooler',
                    'buy_price' => 440000,
                    'sell_price' => 560000,
                    'min_stock' => 4,
                    'has_sn' => false,
                ],

                // --- MONITOR & PERIFERAL ---
                [
                    'category_id' => $catPeripheral->category_id,
                    'product_code' => 'MON-ASUS-VG249QL3A',
                    'product_name' => 'ASUS TUF Gaming VG249QL3A 23.8" Full HD Fast IPS 180Hz 1ms Monitor',
                    'buy_price' => 2250000,
                    'sell_price' => 2650000,
                    'min_stock' => 2,
                    'has_sn' => true,
                    'serials' => ['S4LMQS091821A', 'S4LMQS091822B', 'S4LMQS091823C'],
                ],
                [
                    'category_id' => $catPeripheral->category_id,
                    'product_code' => 'ACC-LOG-G304',
                    'product_name' => 'Logitech G304 Lightspeed Wireless Gaming Mouse Black',
                    'buy_price' => 450000,
                    'sell_price' => 569000,
                    'min_stock' => 5,
                    'has_sn' => false,
                ],
            ];

            foreach ($catalog as $item) {
                $serials = $item['serials'] ?? [];
                unset($item['serials']);

                $product = Product::firstOrCreate(
                    ['product_code' => $item['product_code']],
                    $item
                );

                foreach ($serials as $sn) {
                    ProductSerial::firstOrCreate(
                        ['serial_number' => $sn],
                        [
                            'product_id' => $product->product_id,
                            'status' => 'Available',
                        ]
                    );
                }
            }

            // =========================================================
            // 4. PURCHASE ORDERS & ACCOUNTS PAYABLE (MM & FI-CO)
            // =========================================================
            PurchaseOrder::firstOrCreate(
                ['po_number' => 'PO-202612-001'],
                [
                    'supplier_id' => $suppliers[0]->supplier_id, // PT Synnex Metrodata Indonesia
                    'user_id' => $users['gudang1']->user_id,
                    'status' => 'Received',
                    'po_date' => now()->subDays(5)->toDateString(),
                    'total_amount' => 33600000,
                    'paid_amount' => 20000000,
                    'payment_status' => 'Partial',
                    'due_date' => now()->addDays(15)->toDateString(),
                ]
            );

            PurchaseOrder::firstOrCreate(
                ['po_number' => 'PO-202612-002'],
                [
                    'supplier_id' => $suppliers[2]->supplier_id, // PT Nusantara Jaya Teknologi
                    'user_id' => $users['gudang1']->user_id,
                    'status' => 'Received',
                    'po_date' => now()->subDays(2)->toDateString(),
                    'total_amount' => 13950000,
                    'paid_amount' => 0,
                    'payment_status' => 'Unpaid',
                    'due_date' => now()->addDays(25)->toDateString(),
                ]
            );

            // =========================================================
            // 5. CUSTOMERS (CRM - Pelanggan Bali: Kampus, Villa & Retail)
            // =========================================================
            Customer::firstOrCreate(
                ['customer_code' => 'CUST-0001'],
                [
                    'name' => 'UPT TIK Universitas Pendidikan Ganesha (Undiksha)',
                    'phone' => '0362-22570',
                    'email' => 'upt.tik@undiksha.ac.id',
                    'address' => 'Jl. Udayana No. 11, Banyuasri, Kec. Buleleng, Singaraja, Bali',
                    'segment' => 'Instansi/Sekolah',
                    'notes' => 'Pengadaan rutin workstation lab dan komponen jaringan',
                ]
            );

            Customer::firstOrCreate(
                ['customer_code' => 'CUST-0002'],
                [
                    'name' => 'PT Bali Nirwana Resort & Villa',
                    'phone' => '0361-8471234',
                    'email' => 'it.support@balinirwana.co.id',
                    'address' => 'Jl. Pantai Batu Bolong No. 88, Canggu, Kec. Kuta Utara, Badung, Bali',
                    'segment' => 'Corporate',
                    'notes' => 'Kontrak pengadaan PC Front Office & maintenance berkala',
                ]
            );

            Customer::firstOrCreate(
                ['customer_code' => 'CUST-0003'],
                [
                    'name' => 'I Gede Arya Mahendra',
                    'phone' => '085739128890',
                    'email' => 'arya.mahendra@gmail.com',
                    'address' => 'Jl. Tukad Yeh Aya No. 45, Panjer, Denpasar Selatan, Bali',
                    'segment' => 'Retail',
                    'notes' => 'Pelanggan rakit PC editing & gaming',
                ]
            );

            Customer::firstOrCreate(
                ['customer_code' => 'CUST-0004'],
                [
                    'name' => 'CV Dewata Kreatif Studio',
                    'phone' => '081999241122',
                    'email' => 'finance@dewatakreatif.id',
                    'address' => 'Jl. Raya Puputan No. 112, Renon, Denpasar Timur, Bali',
                    'segment' => 'Corporate',
                    'notes' => 'Studio animasi & video production — pembelian rutin GPU & NVMe',
                ]
            );

            // =========================================================
            // 6. SALES ORDERS & SERVICE ORDERS (DIKOSONGKAN SESUAI PERMINTAAN)
            // =========================================================
            // Transaksi POS (SalesOrder) dan Servis (ServiceOrder) dibiarkan kosong
            // agar siap diinput langsung secara live saat simulasi / demo aplikasi.

            // =========================================================
            // 7. OPERATIONAL EXPENSES / OPEX (FI-CO - Beban Toko di Bali)
            // =========================================================
            $expenses = [
                [
                    'expense_code' => 'EXP-' . date('Ym') . '-001',
                    'category' => 'Listrik_Air_Internet',
                    'description' => 'Tagihan Listrik PLN UP3 Bali & Internet Biznet Dedicated Toko',
                    'amount' => 1850000,
                    'payment_method' => 'Transfer',
                    'expense_date' => now()->startOfMonth()->addDays(2)->toDateString(),
                ],
                [
                    'expense_code' => 'EXP-' . date('Ym') . '-002',
                    'category' => 'Operasional_Toko',
                    'description' => 'Pembelian thermal paste Noctua NT-H1, isopropyl alcohol & perlengkapan workbench teknisi',
                    'amount' => 450000,
                    'payment_method' => 'QRIS',
                    'expense_date' => now()->subDays(1)->toDateString(),
                ],
                [
                    'expense_code' => 'EXP-' . date('Ym') . '-003',
                    'category' => 'Pemasaran',
                    'description' => 'Iklan Instagram & Marketplace Rakit PC Area Denpasar - Singaraja',
                    'amount' => 600000,
                    'payment_method' => 'Transfer',
                    'expense_date' => today()->toDateString(),
                ],
            ];

            foreach ($expenses as $exp) {
                OperationalExpense::firstOrCreate(
                    ['expense_code' => $exp['expense_code']],
                    array_merge($exp, ['user_id' => $users['manager']->user_id])
                );
            }
        });
    }
}
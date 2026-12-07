<?php

namespace Database\Seeders;

use App\Models\Communication;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Finance;
use App\Models\Inventory;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Journal;
use App\Models\Lead;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payroll;
use App\Models\PurchaseOrder;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class EnterpriseDataSeeder extends Seeder
{
    public function run(): void
    {
        $salesUser = User::where('email', 'nadia.kusuma@nusantaraniaga.co.id')->first();
        $gudangUser = User::where('email', 'bagus.santoso@nusantaraniaga.co.id')->first();
        $keuanganUser = User::where('email', 'siti.rahmawati@nusantaraniaga.co.id')->first();

        // 1. Vendor / Pemasok (ESCM)
        $vendorsData = [
            [
                'nama' => 'PT Synnex Metrodata Indonesia',
                'alamat' => 'APL Tower Lt. 42, Jl. Letjen S. Parman Kav. 28, Jakarta Barat',
                'email' => 'sales.enterprise@synnexmetrodata.co.id',
                'telepon' => '021-29345800',
            ],
            [
                'nama' => 'PT Datascrip',
                'alamat' => 'Kawasan Niaga Selatan Blok B-15, Kemayoran, Jakarta Pusat',
                'email' => 'corporate@datascrip.co.id',
                'telepon' => '021-6544515',
            ],
            [
                'nama' => 'PT Astra Graphia Tbk',
                'alamat' => 'Jl. Kramat Raya No. 43, Senen, Jakarta Pusat',
                'email' => 'layanan.bisnis@astragraphia.co.id',
                'telepon' => '021-3909190',
            ],
            [
                'nama' => 'PT Bhinneka Mentari Dimensi',
                'alamat' => 'Jl. Gunung Sahari Raya No. 73C, Jakarta Pusat',
                'email' => 'b2b@bhinneka.com',
                'telepon' => '021-29292828',
            ],
        ];

        $vendors = [];
        foreach ($vendorsData as $v) {
            $vendors[$v['nama']] = Vendor::updateOrCreate(['nama' => $v['nama']], $v);
        }

        // 2. Inventaris Barang (ESCM)
        $inventoryData = [
            [
                'kode_barang' => 'LPT-TP14',
                'nama' => 'Lenovo ThinkPad E14 Gen 5 (Core i5/16GB/512GB)',
                'stok' => 24,
                'stok_minimum' => 8,
                'harga_jual' => 14500000,
                'lokasi_rak' => 'A-01',
                'vendor_id' => $vendors['PT Synnex Metrodata Indonesia']->id,
            ],
            [
                'kode_barang' => 'MNT-DL24',
                'nama' => 'Monitor Dell P2422H 24 Inch FHD IPS',
                'stok' => 35,
                'stok_minimum' => 10,
                'harga_jual' => 3250000,
                'lokasi_rak' => 'A-02',
                'vendor_id' => $vendors['PT Synnex Metrodata Indonesia']->id,
            ],
            [
                'kode_barang' => 'PRT-EP32',
                'nama' => 'Printer Epson EcoTank L3250 Wi-Fi',
                'stok' => 18,
                'stok_minimum' => 6,
                'harga_jual' => 3100000,
                'lokasi_rak' => 'B-01',
                'vendor_id' => $vendors['PT Astra Graphia Tbk']->id,
            ],
            [
                'kode_barang' => 'NET-MK09',
                'nama' => 'Router MikroTik RB4011iGS+RM',
                'stok' => 12,
                'stok_minimum' => 5,
                'harga_jual' => 3850000,
                'lokasi_rak' => 'C-01',
                'vendor_id' => $vendors['PT Bhinneka Mentari Dimensi']->id,
            ],
            [
                'kode_barang' => 'UPS-AP11',
                'nama' => 'UPS APC Back-UPS 1100VA BX1100LI-MS',
                'stok' => 7,
                'stok_minimum' => 10,
                'harga_jual' => 1750000,
                'lokasi_rak' => 'C-03',
                'vendor_id' => $vendors['PT Bhinneka Mentari Dimensi']->id,
            ],
            [
                'kode_barang' => 'KRT-A480',
                'nama' => 'Kertas HVS PaperOne A4 80gsm (1 Dus / 5 Rim)',
                'stok' => 95,
                'stok_minimum' => 25,
                'harga_jual' => 265000,
                'lokasi_rak' => 'D-01',
                'vendor_id' => $vendors['PT Datascrip']->id,
            ],
        ];

        $inventories = [];
        foreach ($inventoryData as $item) {
            $inventories[$item['kode_barang']] = Inventory::updateOrCreate(
                ['kode_barang' => $item['kode_barang']],
                $item
            );
        }

        // 3. Karyawan & Penggajian (ERP HR & Payroll)
        $employeesData = [
            [
                'kode_karyawan' => 'EMP-001',
                'nama' => 'Raka Pratama',
                'email' => 'raka.pratama@nusantaraniaga.co.id',
                'telepon' => '0812-8810-2201',
                'jabatan' => 'IT & System Administrator',
                'bagian' => 'Teknologi Informasi',
                'tanggal_bergabung' => '2023-02-15',
                'status' => 'aktif',
                'gaji_pokok' => 9500000,
                'tunjangan' => 2000000,
                'potongan' => 450000,
            ],
            [
                'kode_karyawan' => 'EMP-002',
                'nama' => 'Nadia Kusuma',
                'email' => 'nadia.kusuma@nusantaraniaga.co.id',
                'telepon' => '0813-9021-4410',
                'jabatan' => 'Account Executive',
                'bagian' => 'Penjualan & CRM',
                'tanggal_bergabung' => '2023-06-01',
                'status' => 'aktif',
                'gaji_pokok' => 8000000,
                'tunjangan' => 2500000,
                'potongan' => 380000,
            ],
            [
                'kode_karyawan' => 'EMP-003',
                'nama' => 'Bagus Santoso',
                'email' => 'bagus.santoso@nusantaraniaga.co.id',
                'telepon' => '0812-7745-8902',
                'jabatan' => 'Manajer Gudang & Logistik',
                'bagian' => 'Operasional & Supply Chain',
                'tanggal_bergabung' => '2022-11-10',
                'status' => 'aktif',
                'gaji_pokok' => 9000000,
                'tunjangan' => 1750000,
                'potongan' => 420000,
            ],
            [
                'kode_karyawan' => 'EMP-004',
                'nama' => 'Siti Rahmawati',
                'email' => 'siti.rahmawati@nusantaraniaga.co.id',
                'telepon' => '0815-6632-1190',
                'jabatan' => 'Finance & Accounting Officer',
                'bagian' => 'Keuangan',
                'tanggal_bergabung' => '2023-04-03',
                'status' => 'aktif',
                'gaji_pokok' => 8500000,
                'tunjangan' => 1500000,
                'potongan' => 400000,
            ],
            [
                'kode_karyawan' => 'EMP-005',
                'nama' => 'Hendra Wijaya',
                'email' => 'hendra.wijaya@nusantaraniaga.co.id',
                'telepon' => '0811-9001-7755',
                'jabatan' => 'Direktur Operasional',
                'bagian' => 'Manajemen',
                'tanggal_bergabung' => '2021-01-12',
                'status' => 'aktif',
                'gaji_pokok' => 18000000,
                'tunjangan' => 4500000,
                'potongan' => 950000,
            ],
        ];

        $periodeGaji = now()->subMonth()->format('Y-m');
        foreach ($employeesData as $emp) {
            $gajiPokok = $emp['gaji_pokok'];
            $tunjangan = $emp['tunjangan'];
            $potongan = $emp['potongan'];
            unset($emp['gaji_pokok'], $emp['tunjangan'], $emp['potongan']);

            $employee = Employee::updateOrCreate(['kode_karyawan' => $emp['kode_karyawan']], $emp);

            Payroll::updateOrCreate(
                ['employee_id' => $employee->id, 'periode' => $periodeGaji],
                [
                    'gaji_pokok' => $gajiPokok,
                    'tunjangan' => $tunjangan,
                    'potongan' => $potongan,
                    'total_gaji' => $gajiPokok + $tunjangan - $potongan,
                ]
            );
        }

        // 4. Prospek (CRM Leads) & Komunikasi
        $leadsData = [
            [
                'nama' => 'PT Mandiri Karya Konstruksi',
                'email' => 'pengadaan@mandirikonstruksi.co.id',
                'telepon' => '021-57903321',
                'kebutuhan' => 'Pengadaan 10 unit laptop kerja dan 10 monitor untuk tim proyek baru',
                'anggaran' => 180000000,
                'frekuensi_komunikasi' => 4,
                'status' => 'deal',
                'skor_prioritas' => 88.50,
            ],
            [
                'nama' => 'CV Sinar Harapan Logistik',
                'email' => 'operasional@sinarharapanlog.id',
                'telepon' => '031-8472210',
                'kebutuhan' => 'Peremajaan perangkat jaringan kantor cabang Surabaya & printer operasional',
                'anggaran' => 45000000,
                'frekuensi_komunikasi' => 3,
                'status' => 'deal',
                'skor_prioritas' => 76.00,
            ],
            [
                'nama' => 'PT Medika Sehat Sentosa',
                'email' => 'it@medikasentosa.co.id',
                'telepon' => '022-7319044',
                'kebutuhan' => 'Kebutuhan 15 unit UPS untuk ruang server klinik dan kertas administrasi rutin',
                'anggaran' => 35000000,
                'frekuensi_komunikasi' => 2,
                'status' => 'negotiation',
                'skor_prioritas' => 68.00,
            ],
            [
                'nama' => 'Koperasi Sejahtera Bersama',
                'email' => 'admin@koperasisejahtera.or.id',
                'telepon' => '024-3548821',
                'kebutuhan' => 'Penawaran awal 5 unit laptop administrasi dan printer kasir',
                'anggaran' => 85000000,
                'frekuensi_komunikasi' => 1,
                'status' => 'prospect',
                'skor_prioritas' => 54.00,
            ],
        ];

        $leads = [];
        foreach ($leadsData as $l) {
            $leads[$l['nama']] = Lead::updateOrCreate(['email' => $l['email']], $l);
        }

        // Log komunikasi untuk leads
        Communication::firstOrCreate(
            ['lead_id' => $leads['PT Mandiri Karya Konstruksi']->id, 'tanggal' => now()->subDays(14)->toDateString()],
            [
                'channel' => 'tatap_muka',
                'catatan' => 'Presentasi spesifikasi ThinkPad E14 dan negosiasi termin pembayaran 30 hari.',
            ]
        );
        Communication::firstOrCreate(
            ['lead_id' => $leads['PT Medika Sehat Sentosa']->id, 'tanggal' => now()->subDays(5)->toDateString()],
            [
                'channel' => 'whatsapp',
                'catatan' => 'Mengirimkan penawaran harga resmi untuk 15 unit UPS APC 1100VA.',
            ]
        );

        // 5. Pelanggan (CRM Customers)
        $cust1 = Customer::updateOrCreate(
            ['email' => 'pengadaan@mandirikonstruksi.co.id'],
            [
                'nama' => 'PT Mandiri Karya Konstruksi',
                'telepon' => '021-57903321',
                'alamat' => 'Jl. Jend. Sudirman Kav. 52-53, Jakarta Selatan',
                'lead_id' => $leads['PT Mandiri Karya Konstruksi']->id,
            ]
        );

        $cust2 = Customer::updateOrCreate(
            ['email' => 'operasional@sinarharapanlog.id'],
            [
                'nama' => 'CV Sinar Harapan Logistik',
                'telepon' => '031-8472210',
                'alamat' => 'Jl. Raya Margomulyo No. 44, Surabaya',
                'lead_id' => $leads['CV Sinar Harapan Logistik']->id,
            ]
        );

        // 6. Invoice, Order, dan Transaksi Keuangan yang Konsisten
        // Order 1 (Lunas & Diterima)
        $totalOrder1 = (5 * 14500000) + (5 * 3250000); // 88.750.000
        $inv1 = Invoice::updateOrCreate(
            ['nomor_invoice' => 'INV-2026-0001'],
            [
                'customer_id' => $cust1->id,
                'tanggal_terbit' => now()->subDays(12)->toDateString(),
                'jatuh_tempo' => now()->addDays(18)->toDateString(),
                'total' => $totalOrder1,
                'status' => 'lunas',
                'catatan' => 'Pembayaran via transfer bank BCA atas nama PT Mandiri Karya Konstruksi.',
            ]
        );

        InvoiceItem::firstOrCreate(
            ['invoice_id' => $inv1->id, 'nama_item' => 'Lenovo ThinkPad E14 Gen 5 (Core i5/16GB/512GB)'],
            ['jumlah' => 5, 'harga' => 14500000, 'subtotal' => 72500000]
        );
        InvoiceItem::firstOrCreate(
            ['invoice_id' => $inv1->id, 'nama_item' => 'Monitor Dell P2422H 24 Inch FHD IPS'],
            ['jumlah' => 5, 'harga' => 3250000, 'subtotal' => 16250000]
        );

        $order1 = Order::updateOrCreate(
            ['nomor_order' => 'ORD-2026-0001'],
            [
                'customer_id' => $cust1->id,
                'invoice_id' => $inv1->id,
                'status' => 'dikonfirmasi',
                'status_pengiriman' => 'diterima',
                'no_resi' => 'JNE-CORP-99182736',
                'tanggal' => now()->subDays(12)->toDateString(),
                'total' => $totalOrder1,
                'catatan' => 'Dikirim ke kantor proyek Jakarta Selatan, diterima oleh bagian GA.',
                'created_by' => $salesUser?->id,
            ]
        );

        OrderItem::firstOrCreate(
            ['order_id' => $order1->id, 'inventory_id' => $inventories['LPT-TP14']->id],
            ['jumlah' => 5, 'harga' => 14500000, 'subtotal' => 72500000]
        );
        OrderItem::firstOrCreate(
            ['order_id' => $order1->id, 'inventory_id' => $inventories['MNT-DL24']->id],
            ['jumlah' => 5, 'harga' => 3250000, 'subtotal' => 16250000]
        );

        // Order 2 (Dikonfirmasi, dalam pengiriman)
        $totalOrder2 = (3 * 3850000) + (4 * 3100000); // 23.950.000
        $inv2 = Invoice::updateOrCreate(
            ['nomor_invoice' => 'INV-2026-0002'],
            [
                'customer_id' => $cust2->id,
                'tanggal_terbit' => now()->subDays(4)->toDateString(),
                'jatuh_tempo' => now()->addDays(26)->toDateString(),
                'total' => $totalOrder2,
                'status' => 'diterbitkan',
                'catatan' => 'Termin pembayaran 30 hari sejak barang dikirim.',
            ]
        );

        InvoiceItem::firstOrCreate(
            ['invoice_id' => $inv2->id, 'nama_item' => 'Router MikroTik RB4011iGS+RM'],
            ['jumlah' => 3, 'harga' => 3850000, 'subtotal' => 11550000]
        );
        InvoiceItem::firstOrCreate(
            ['invoice_id' => $inv2->id, 'nama_item' => 'Printer Epson EcoTank L3250 Wi-Fi'],
            ['jumlah' => 4, 'harga' => 3100000, 'subtotal' => 12400000]
        );

        $order2 = Order::updateOrCreate(
            ['nomor_order' => 'ORD-2026-0002'],
            [
                'customer_id' => $cust2->id,
                'invoice_id' => $inv2->id,
                'status' => 'dikonfirmasi',
                'status_pengiriman' => 'dikirim',
                'no_resi' => 'SICEPAT-B2B-440219',
                'tanggal' => now()->subDays(4)->toDateString(),
                'total' => $totalOrder2,
                'catatan' => 'Pengiriman ekspedisi kargo ke cabang Surabaya.',
                'created_by' => $salesUser?->id,
            ]
        );

        OrderItem::firstOrCreate(
            ['order_id' => $order2->id, 'inventory_id' => $inventories['NET-MK09']->id],
            ['jumlah' => 3, 'harga' => 3850000, 'subtotal' => 11550000]
        );
        OrderItem::firstOrCreate(
            ['order_id' => $order2->id, 'inventory_id' => $inventories['PRT-EP32']->id],
            ['jumlah' => 4, 'harga' => 3100000, 'subtotal' => 12400000]
        );

        // 7. Purchase Order & Pergerakan Stok (ESCM)
        PurchaseOrder::updateOrCreate(
            ['nomor_po' => 'PO-2026-0001'],
            [
                'vendor_id' => $vendors['PT Bhinneka Mentari Dimensi']->id,
                'inventory_id' => $inventories['UPS-AP11']->id,
                'jumlah' => 15,
                'status' => 'dipesan',
                'tanggal' => now()->subDays(2)->toDateString(),
            ]
        );

        StockMovement::firstOrCreate(
            ['inventory_id' => $inventories['LPT-TP14']->id, 'referensi' => 'ORD-2026-0001'],
            [
                'tipe' => 'keluar',
                'jumlah' => 5,
                'keterangan' => 'Pengiriman pesanan PT Mandiri Karya Konstruksi',
                'tanggal' => now()->subDays(11)->toDateString(),
                'created_by' => $gudangUser?->id,
            ]
        );

        // 8. Keuangan & Jurnal Akuntansi (ERP Finance & Journals)
        $fin1 = Finance::updateOrCreate(
            ['kode_transaksi' => 'TRX-2026-0001'],
            [
                'invoice_id' => $inv1->id,
                'jenis' => 'pemasukan',
                'kategori' => 'Penjualan Produk',
                'nominal' => $totalOrder1,
                'tanggal' => now()->subDays(10)->toDateString(),
                'deskripsi' => 'Pelunasan INV-2026-0001 dari PT Mandiri Karya Konstruksi',
                'created_by' => $keuanganUser?->id,
            ]
        );

        Journal::firstOrCreate(
            ['finance_id' => $fin1->id, 'akun_debit' => 'Kas / Bank BCA'],
            [
                'akun_kredit' => 'Pendapatan Penjualan',
                'nominal' => $totalOrder1,
                'tanggal' => now()->subDays(10)->toDateString(),
                'keterangan' => 'Penerimaan pelunasan INV-2026-0001',
            ]
        );

        $fin2 = Finance::updateOrCreate(
            ['kode_transaksi' => 'TRX-2026-0002'],
            [
                'invoice_id' => null,
                'jenis' => 'pengeluaran',
                'kategori' => 'Operasional Gudang & Logistik',
                'nominal' => 4250000,
                'tanggal' => now()->subDays(3)->toDateString(),
                'deskripsi' => 'Biaya ekspedisi kargo pengiriman perangkat ke Surabaya dan perlengkapan packing',
                'created_by' => $keuanganUser?->id,
            ]
        );

        Journal::firstOrCreate(
            ['finance_id' => $fin2->id, 'akun_debit' => 'Beban Pengiriman & Logistik'],
            [
                'akun_kredit' => 'Kas / Bank BCA',
                'nominal' => 4250000,
                'tanggal' => now()->subDays(3)->toDateString(),
                'keterangan' => 'Pembayaran biaya kargo pengiriman B2B',
            ]
        );
    }
}

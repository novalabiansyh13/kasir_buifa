<?php

namespace Tests\Unit;

use App\Models\KasbonModel;
use App\Models\KasbonPembayaranModel;
use App\Services\Kasbon\KasbonService;
use CodeIgniter\Test\CIUnitTestCase;
use DomainException;

/**
 * @internal
 */
final class KasbonServiceTest extends CIUnitTestCase
{
    public function testSimpanKasbonThrowsExceptionWhenNamaEmpty(): void
    {
        $service = new KasbonService();
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Nama pelanggan wajib diisi.');

        $service->simpanKasbon([
            'nama_pelanggan' => '',
            'total_kasbon'   => 50000,
        ], 'admin');
    }

    public function testSimpanKasbonThrowsExceptionWhenTotalInvalid(): void
    {
        $service = new KasbonService();
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Nominal kasbon harus lebih dari 0.');

        $service->simpanKasbon([
            'nama_pelanggan' => 'Pak Budi',
            'total_kasbon'   => 0,
        ], 'admin');
    }

    public function testSimpanKasbonSuccessWithMocks(): void
    {
        $mockKasbon = $this->createMock(KasbonModel::class);
        $mockKasbon->expects($this->once())
            ->method('store')
            ->with($this->callback(function ($data) {
                return $data['nama_pelanggan'] === 'Bu Siti'
                    && $data['total_kasbon'] === 75000.0
                    && $data['sisa_kasbon'] === 75000.0
                    && $data['status'] === 'belum_lunas'
                    && $data['no_telepon'] === '08123456789';
            }))
            ->willReturn(15);

        $service = new KasbonService($mockKasbon);
        $result = $service->simpanKasbon([
            'nama_pelanggan' => 'Bu Siti',
            'no_telepon'     => '08123456789',
            'total_kasbon'   => 75000,
            'catatan'        => 'Beras dan minyak',
        ], 'kasir1');

        $this->assertSame(15, $result['id_kasbon']);
        $this->assertSame('Bu Siti', $result['nama_pelanggan']);
        $this->assertSame(75000.0, $result['total_kasbon']);
        $this->assertSame(75000.0, $result['sisa_kasbon']);
        $this->assertSame('belum_lunas', $result['status']);
    }

    public function testBayarKasbonThrowsExceptionWhenNotFound(): void
    {
        $mockKasbon = $this->createMock(KasbonModel::class);
        $mockKasbon->method('getOne')->willReturn(null);

        $service = new KasbonService($mockKasbon);
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Data kasbon tidak ditemukan.');

        $service->bayarKasbon(999, 10000, 'cicil', 'admin');
    }

    public function testBayarKasbonThrowsExceptionWhenAlreadyPaid(): void
    {
        $mockKasbon = $this->createMock(KasbonModel::class);
        $mockKasbon->method('getOne')->willReturn([
            'id_kasbon'   => 1,
            'status'      => 'lunas',
            'sisa_kasbon' => 0,
        ]);

        $service = new KasbonService($mockKasbon);
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Kasbon ini sudah lunas.');

        $service->bayarKasbon(1, 10000, 'cicil', 'admin');
    }

    public function testBayarKasbonThrowsExceptionWhenAmountExceedsDebt(): void
    {
        $mockKasbon = $this->createMock(KasbonModel::class);
        $mockKasbon->method('getOne')->willReturn([
            'id_kasbon'   => 1,
            'status'      => 'belum_lunas',
            'sisa_kasbon' => 50000.0,
        ]);

        $service = new KasbonService($mockKasbon);
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Nominal pembayaran melebihi sisa hutang.');

        $service->bayarKasbon(1, 60000, 'lebih', 'admin');
    }

    public function testBayarKasbonPartialAndFullSettlement(): void
    {
        // 1. Partial payment (cicil)
        $mockKasbon = $this->createMock(KasbonModel::class);
        $mockKasbon->method('getOne')->with(5)->willReturn([
            'id_kasbon'       => 5,
            'total_kasbon'    => 100000.0,
            'total_terbayar'  => 0.0,
            'sisa_kasbon'     => 100000.0,
            'status'          => 'belum_lunas',
        ]);

        $mockPembayaran = $this->createMock(KasbonPembayaranModel::class);
        $mockPembayaran->expects($this->once())
            ->method('store')
            ->with($this->callback(function ($data) {
                return $data['id_kasbon'] === 5 && $data['nominal_bayar'] === 40000.0;
            }))
            ->willReturn(1);

        $mockKasbon->expects($this->once())
            ->method('edit')
            ->with($this->callback(function ($data) {
                return $data['total_terbayar'] === 40000.0
                    && $data['sisa_kasbon'] === 60000.0
                    && $data['status'] === 'belum_lunas';
            }), 5)
            ->willReturn(true);

        $mockDb = $this->getMockBuilder(\stdClass::class)
            ->addMethods(['transBegin', 'transCommit', 'transRollback'])
            ->getMock();
        $mockDb->expects($this->once())->method('transBegin');
        $mockDb->expects($this->once())->method('transCommit');

        $service = new KasbonService($mockKasbon, $mockPembayaran, $mockDb);
        $res = $service->bayarKasbon(5, 40000.0, 'Cicilan pertama', 'admin');

        $this->assertSame(5, $res['id_kasbon']);
        $this->assertSame(40000.0, $res['nominal_bayar']);
        $this->assertSame(40000.0, $res['total_terbayar']);
        $this->assertSame(60000.0, $res['sisa_kasbon']);
        $this->assertSame('belum_lunas', $res['status']);
    }

    public function testBayarKasbonFullSettlementSetsStatusToLunas(): void
    {
        $mockKasbon = $this->createMock(KasbonModel::class);
        $mockKasbon->method('getOne')->with(10)->willReturn([
            'id_kasbon'       => 10,
            'total_kasbon'    => 50000.0,
            'total_terbayar'  => 0.0,
            'sisa_kasbon'     => 50000.0,
            'status'          => 'belum_lunas',
        ]);

        $mockPembayaran = $this->createMock(KasbonPembayaranModel::class);
        $mockPembayaran->expects($this->once())
            ->method('store')
            ->willReturn(2);

        $mockKasbon->expects($this->once())
            ->method('edit')
            ->with($this->callback(function ($data) {
                return $data['total_terbayar'] === 50000.0
                    && $data['sisa_kasbon'] === 0.0
                    && $data['status'] === 'lunas';
            }), 10)
            ->willReturn(true);

        $mockDb = $this->getMockBuilder(\stdClass::class)
            ->addMethods(['transBegin', 'transCommit', 'transRollback'])
            ->getMock();
        $mockDb->expects($this->once())->method('transBegin');
        $mockDb->expects($this->once())->method('transCommit');

        $service = new KasbonService($mockKasbon, $mockPembayaran, $mockDb);
        $res = $service->bayarKasbon(10, 50000.0, 'Bayar lunas', 'admin');

        $this->assertSame('lunas', $res['status']);
        $this->assertSame(0.0, $res['sisa_kasbon']);
    }

    public function testGetDetailReturnsKasbonAndPembayaran(): void
    {
        $mockKasbon = $this->createMock(KasbonModel::class);
        $mockKasbon->method('getOne')->with(3)->willReturn(['id_kasbon' => 3, 'nama_pelanggan' => 'Andi', 'id_transaksi' => null]);

        $mockPembayaran = $this->createMock(KasbonPembayaranModel::class);
        $mockPembayaran->method('getByKasbon')->with(3)->willReturn([
            ['id_pembayaran' => 1, 'nominal_bayar' => 20000.0]
        ]);

        $service = new KasbonService($mockKasbon, $mockPembayaran);
        $detail = $service->getDetail(3);

        $this->assertSame('Andi', $detail['kasbon']['nama_pelanggan']);
        $this->assertCount(1, $detail['pembayaran']);
        $this->assertIsArray($detail['items']);
        $this->assertEmpty($detail['items']);
    }

    public function testSanitizeDateRangeNormalAndReversed(): void
    {
        $service = new KasbonService();
        [$start, $end] = $service->sanitizeDateRange('2026-10-01', '2026-10-05');
        $this->assertSame('2026-10-01', $start);
        $this->assertSame('2026-10-05', $end);

        [$startRev, $endRev] = $service->sanitizeDateRange('2026-10-10', '2026-10-01');
        $this->assertSame('2026-10-01', $startRev);
        $this->assertSame('2026-10-10', $endRev);

        [$startNull, $endNull] = $service->sanitizeDateRange(null, null);
        $this->assertSame(date('Y-m-01'), $startNull);
        $this->assertSame(date('Y-m-t'), $endNull);
    }

    public function testHapusKasbonDeletesSuccessfully(): void
    {
        $mockKasbon = $this->createMock(KasbonModel::class);
        $mockKasbon->method('getOne')->with(3)->willReturn(['id_kasbon' => 3]);
        $mockKasbon->expects($this->once())->method('destroy')->with(3)->willReturn(true);

        $service = new KasbonService($mockKasbon);
        $result = $service->hapusKasbon(3);

        $this->assertTrue($result);
    }

    public function testGetSummaryPassesDateRangeToModel(): void
    {
        $mockKasbon = $this->createMock(KasbonModel::class);
        $mockKasbon->expects($this->once())
            ->method('getSummary')
            ->with('2026-10-01', '2026-10-05')
            ->willReturn([
                'total_sisa_piutang' => 50000.0,
                'total_kasbon'       => 100000.0,
                'total_terbayar'     => 50000.0,
                'count_belum_lunas'  => 1,
                'count_lunas'        => 1,
                'total_kasbon_count' => 2,
            ]);

        $service = new KasbonService($mockKasbon);
        $summary = $service->getSummary('2026-10-01', '2026-10-05');

        $this->assertSame(50000.0, $summary['total_sisa_piutang']);
        $this->assertSame(100000.0, $summary['total_kasbon']);
        $this->assertSame(1, $summary['count_belum_lunas']);
    }
}

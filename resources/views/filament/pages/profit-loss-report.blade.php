<x-filament-panels::page>
    <div style="max-width: 900px; margin: 0 auto;">
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px;">
            <div style="background: #1c0f13; border: 1px solid #7f1d1d; border-radius: 14px; padding: 20px;">
                <div style="color: #fecaca; font-size: 14px; margin-bottom: 8px;">
                    Total Pendapatan
                </div>
                <div style="color: white; font-size: 26px; font-weight: bold;">
                    Rp {{ number_format($totalIncome, 0, ',', '.') }}
                </div>
            </div>

            <div style="background: #1c0f13; border: 1px solid #7f1d1d; border-radius: 14px; padding: 20px;">
                <div style="color: #fecaca; font-size: 14px; margin-bottom: 8px;">
                    Total Beban
                </div>
                <div style="color: white; font-size: 26px; font-weight: bold;">
                    Rp {{ number_format($totalExpense, 0, ',', '.') }}
                </div>
            </div>

            <div style="background: linear-gradient(135deg, #3f0d12, #8b1e3f); border: 1px solid #fca5a5; border-radius: 14px; padding: 20px;">
                <div style="color: #fee2e2; font-size: 14px; margin-bottom: 8px;">
                    Laba Bersih
                </div>
                <div style="color: white; font-size: 26px; font-weight: bold;">
                    Rp {{ number_format($netProfit, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 24px;">
            <h2 style="color: #3f0d12; font-size: 22px; font-weight: bold; margin-bottom: 20px;">
                Rincian Laporan Laba Rugi
            </h2>

            <table style="width: 100%; border-collapse: collapse; color: #111827;">
                <thead>
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <th style="text-align: left; padding: 12px;">Komponen</th>
                        <th style="text-align: right; padding: 12px;">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="padding: 12px;">Pendapatan</td>
                        <td style="padding: 12px; text-align: right;">
                            Rp {{ number_format($totalIncome, 0, ',', '.') }}
                        </td>
                    </tr>

                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="padding: 12px;">Beban</td>
                        <td style="padding: 12px; text-align: right;">
                            Rp {{ number_format($totalExpense, 0, ',', '.') }}
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 14px 12px; font-weight: bold;">Laba Bersih</td>
                        <td style="padding: 14px 12px; text-align: right; font-weight: bold; color: #8b1e3f;">
                            Rp {{ number_format($netProfit, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-filament-panels::page>
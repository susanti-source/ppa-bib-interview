<?php

namespace App\Support;

final class InterviewCriteria
{
    public const SCORES = ['Sangat Kurang', 'Kurang', 'Cukup', 'Baik', 'Sangat Baik'];

    public const ASPECTS = [
        'Penampilan Kesehatan Fisik' => [
            'label' => 'Penampilan Kesehatan Fisik',
            'low' => ['Lemah, pucat, loyo, sakit.'],
            'high' => ['Tegas, kuat, antusias, bersemangat.'],
        ],
        'Kepercayaan Diri' => [
            'label' => 'Kepercayaan Diri',
            'low' => ['Menghindari eye contact, malu-malu.'],
            'high' => ['Ada eye contact, bersikap apa adanya disertai ketegasan.'],
        ],
        'Komunikasi' => [
            'label' => 'Komunikasi',
            'low' => ['Jawaban tidak sesuai pertanyaan, bertele-tele, suara tidak jelas.'],
            'high' => ['Responsif. Jawaban sesuai pertanyaan, jelas, dan tidak bertele-tele.'],
        ],
        'Sikap' => [
            'label' => 'Sikap',
            'low' => ['Sombong, mudah tersinggung, pemberontak, pengeluh.'],
            'high' => ['Sopan, ramah, mau bekerja sama, membantu.'],
        ],
        'Motivasi Kerja' => [
            'label' => 'Motivasi Kerja',
            'low' => ['Tidak mengetahui tujuan bekerja, hanya ingin mengikuti keinginan orang lain.'],
            'high' => ['Mengaplikasikan pengetahuan, mendapatkan pengalaman lebih baik lagi.'],
        ],
        'Pengetahuan & Keahlian' => [
            'label' => 'Pengetahuan & Keahlian',
            'low' => ['Terbatas, belum memenuhi standar, harus banyak dilatih.'],
            'high' => ['Mengetahui banyak hal, terbiasa melakukan tugas yang sama.'],
        ],
        'Kemampuan Komputer (MS Word/Excel)' => [
            'label' => 'Kemampuan Komputer MS. Word, Excel',
            'low' => ['Tidak mengetahui sama sekali atau belum pernah memakai.'],
            'high' => ['Sering mengaplikasikan, memahami manfaatnya, dapat mengajarkan orang lain.'],
        ],
        'Keterampilan Bahasa Inggris' => [
            'label' => 'Keterampilan Bahasa Inggris',
            'low' => ['Tidak mengerti sama sekali, tidak dapat mengucapkan satu kalimat pun.'],
            'high' => ['Mampu mengerti dan dapat menjawab, fasih dan lancar.'],
        ],
        'Kesesuaian Minat dengan Kondisi Kerja' => [
            'label' => 'Kesesuaian Minat dengan Kondisi Kerja',
            'low' => ['Tidak bersedia menjalani waktu kerja yang ditetapkan (shift dan/atau overtime), keberatan dengan situasi pekerjaan.'],
            'high' => ['Bersedia menerima apa pun kondisi kerja, menyenangi tugas yang akan diberikan, ada keinginan untuk berkarier.'],
        ],
        'Safety - Pengetahuan Keselamatan Kerja' => [
            'label' => 'Safety - Pengetahuan Keselamatan Kerja',
            'low' => ['Tidak mengetahui terkait keselamatan kerja dan tanggung jawab keselamatan kerja di perusahaan.'],
            'high' => ['Mampu menjawab terkait keselamatan kerja dan tanggung jawab keselamatan kerja di perusahaan.'],
        ],
        'Safety - Pemahaman Bahaya' => [
            'label' => 'Safety - Pemahaman Bahaya',
            'low' => ['Tidak mengetahui arti/definisi bahaya, tidak dapat memberikan contoh satu pun.'],
            'high' => ['Mampu dan mengetahui arti bahaya serta memberikan contohnya.'],
        ],
        'Safety - Safety Talk/P5M' => [
            'label' => 'Safety - Safety Talk/P5M',
            'low' => ['Tidak mengetahui terkait Safety Talk/P5M, tidak dapat memberikan contoh materi Safety Talk/P5M.'],
            'high' => ['Mengetahui terkait Safety Talk/P5M dan pernah mengikutinya, mampu memberikan contoh materi Safety Talk/P5M.'],
        ],
    ];
}

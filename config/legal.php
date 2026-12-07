<?php

/*
 * Details shown on the Kebijakan Privasi and Ketentuan Layanan pages (D-99, D-100).
 * A value still in [square brackets] is a blank the team must fill in: the pages show it
 * highlighted in yellow so it can't be missed. Run `php artisan config:clear` after editing.
 */
return [
    // Who runs BaliHabit and is responsible for the data (the "Pengelola").
    'operator' => 'Aolani Data',

    // Where parents send questions and data requests (access, correction, deletion).
    'contact_email' => 'aolanidata@gmail.com',

    // The date these texts take effect.
    'effective_date' => '1 Desember 2026',

    // Free or paid, as a phrase that completes "Layanan disediakan …".
    'pricing' => 'tanpa dipungut biaya',

    // The company that hosts the website and database.
    'hosting' => 'Hostinger',

    // The district court for disputes (the office is in Gianyar).
    'court' => 'Pengadilan Negeri Gianyar',
];

<?php

// Titik masuk Vercel: semua request (selain file statis di public/)
// diteruskan ke front controller Laravel yang biasa.
require __DIR__ . '/../public/index.php';

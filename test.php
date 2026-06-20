<?php try { $q = App\Models\QuizQuestion::create(['quiz_id' => 1, 'jenis_soal' => 'esai', 'pertanyaan' => 'Testing']); var_dump($q->id); } catch (\Exception $e) { echo $e->getMessage(); }

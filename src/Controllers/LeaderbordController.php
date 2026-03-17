<?php
namespace App\Controllers;

use App\Models\Quizz;

class LeaderbordController {
    public function showRank()
    {
        $rank = Quizz::getRank();
        require VIEW_PATH . '/leader/index.php';
    }
}
 ?>
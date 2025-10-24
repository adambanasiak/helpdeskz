<?php
namespace App\Models;
use CodeIgniter\Model;

class TicketNotesModel extends Model
{
    protected $table      = 'ticket_notes';
    protected $primaryKey = 'id';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
    ];
    protected $protectFields = false;
    protected $useTimestamps = false;
    protected $skipValidation = true;
}

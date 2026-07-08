<?php

namespace App\Jobs;

use App\Models\Property;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DemoJob implements ShouldQueue
{
    use Queueable;

    public $deleteWhenMissingModels = true;

    /**
     * Create a new job instance
     */
    public function __construct(private Property $property) // Si on veut vraiment serializer le model
    {
        // $this->property = $property->withoutRelations(); -- On ne veut pas les relations 
    }

    /**
     * Execute the job
     */
    public function handle(): void
    {
        // $this->property->refresh(); -- On veut la dernière version du model au moment de faire le traitement
        echo $this->property->title;
    }
}

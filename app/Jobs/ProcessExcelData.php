<?php

namespace App\Jobs;
use App\Events\ExcelDataUpload;
use App\Models\ExcelUp;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessExcelData implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $data;
    public function __construct($data)
    {
        //
        $this->data = $data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try{
            event( new ExcelDataUpload('processing',null));
            sleep(2);

            foreach ( $this->data as $row) {

                if ($row[0] === 'name' || $row[0] === null) continue;

                ExcelUp::updateOrCreate(
                    ['unique_key' => mb_convert_encoding($row[0], 'UTF-8', 'auto')],
                    [
                        'product_title' => mb_convert_encoding($row[1], 'UTF-8', 'auto'),
                        'product_description' => mb_convert_encoding($row[2], 'UTF-8', 'auto'),
                        'style#' => mb_convert_encoding($row[3], 'UTF-8', 'auto'),
                        'sanmar_mainframe_color' => mb_convert_encoding($row[4], 'UTF-8', 'auto'),
                        'size' => mb_convert_encoding($row[5], 'UTF-8', 'auto'),
                        'color_name' => mb_convert_encoding($row[6], 'UTF-8', 'auto'),
                        'piece_price' => mb_convert_encoding($row[7], 'UTF-8', 'auto'),
                    ]
                );
            }
            event( new ExcelDataUpload( 'success', $this->data));

        }catch(\Exception $e){
            event( new ExcelDataUpload('failed', null));
        }
    }
}

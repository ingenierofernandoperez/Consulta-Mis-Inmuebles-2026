<?php

namespace App\Imports;
use App\Models\Post;
use Maatwebsite\Excel\Concerns\ToModel;

class PostImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Post([
            'id' => $row[0],
            'title' => $row[1],
            'subtitle' => $row[2],
            'slug' => $row[3],
            'categorypost_id' => $row[4],
            'attribute_posts' => $row[5],
            'description' => $row[6],
            'extract' => $row[7],
            'source' => $row[8],
            'published' => $row[9],
            'link' => $row[10],
            'author_id' => $row[11],
            'file' => $row[12],
            'files' => $row[13],
            'image' => $row[14],
            'images' => $row[15],
            'video' => $row[16],
            'videos' => $row[17],
            'audios' => $row[18],
            'audio' => $row[19],
            'active' => $row[20],
            'rating' => $row[21],
            'created_at' => $row[22],
            'updated_at' => $row[23],
            'deleted_at' => $row[24],
        ]);
    }
}

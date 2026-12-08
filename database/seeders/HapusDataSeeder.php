<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\KomentarEvent;
use App\Models\KomentarPost;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Menghapus hanya data yang dibuat seeder (penanda dari_seed = true).
 * Jalankan dengan: php artisan db:seed --class=HapusDataSeeder
 */
class HapusDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $idUser = User::where('dari_seed', true)->pluck('id')->all();
            $idPost = Post::where('dari_seed', true)->pluck('id')->all();

            // Komentar yang ditulis akun seeder (termasuk balasannya) dihapus dulu
            DB::table('komentar_posts')->whereIn('user_id', $idUser)->delete();
            DB::table('komentar_events')->whereIn('user_id', $idUser)->delete();

            // Komentar dan suka pada postingan seeder
            DB::table('komentar_posts')->whereIn('post_id', $idPost)->delete();
            DB::table('post_likes')->whereIn('post_id', $idPost)->delete();
            Post::whereIn('id', $idPost)->forceDelete();

            // Event seeder ikut menghapus suka dan komentarnya lewat foreign key
            Event::where('dari_seed', true)->delete();

            User::whereIn('id', $idUser)->delete();

            // Penghitung suka dan komentar pada postingan dan event yang tersisa dihitung ulang
            Post::query()->each(function (Post $post) {
                $post->timestamps = false;
                $post->suka = DB::table('post_likes')->where('post_id', $post->id)->count();
                $post->komentar = KomentarPost::where('post_id', $post->id)->count();
                $post->save();
            });

            Event::query()->each(function (Event $event) {
                $event->timestamps = false;
                $event->suka = DB::table('event_likes')->where('event_id', $event->id)->count();
                $event->komentar = KomentarEvent::where('event_id', $event->id)->count();
                $event->save();
            });
        });
    }
}

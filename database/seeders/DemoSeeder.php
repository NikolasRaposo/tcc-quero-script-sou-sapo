<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Conteúdo da demo pública: capítulos, artes da comunidade e tópicos do fórum,
 * usando as imagens que já estão em public/img. Conta de leitura:
 * leitor@sousapo.demo / sousapo
 */
class DemoSeeder extends Seeder
{
    public function run()
    {
        $now = now();
        $at = fn ($days) => $now->copy()->subDays($days);

        $users = [
            ['Leitor da demo', 'Leitor', 'Conta de demonstração.', 'leitor@sousapo.demo', '1.jpeg'],
            ['Marina Alves', 'Mari', 'Desenho nas horas vagas e leio tudo que sai.', 'marina@sousapo.demo', '3.jpeg'],
            ['Caio Prado', 'Caio_Sapo', 'Teorias sobre o Deus desde o capítulo 1.', 'caio@sousapo.demo', '5.jpeg'],
            ['Bianca Rocha', 'Bia', 'Fanart e café.', 'bianca@sousapo.demo', '7.jpeg'],
        ];
        foreach ($users as $i => [$name, $nick, $bio, $email, $photo]) {
            DB::table('users')->insert([
                'name' => $name, 'nick' => $nick, 'bio' => $bio, 'email' => $email,
                'profile_photo_path' => $photo, 'password' => bcrypt('sousapo'), 'is_admin' => false,
                'created_at' => $at(40 - $i), 'updated_at' => $at(40 - $i),
            ]);
        }

        foreach ([1 => 'O sapo que não sabia programar', 2 => 'Bugs na floresta', 3 => 'O compilador sagrado'] as $n => $name) {
            DB::table('chapters')->insert([
                'chapter_name' => $name, 'chapter_number' => (string) $n, 'pages' => '2',
                'path' => "hq/capa_{$n}.jpg", 'status' => true,
                'created_at' => $at(30 - $n * 7), 'updated_at' => $at(30 - $n * 7),
            ]);
            DB::table('pages')->insert([
                ['chapter_number' => $n, 'page_number' => '1', 'path' => "hq/capa_{$n}.jpg", 'status' => true],
                ['chapter_number' => $n, 'page_number' => '2', 'path' => 'hq/Pagina.png', 'status' => true],
            ]);
        }

        $artes = [
            ['concept_1.jpg', 'Concept do SouSapo', 'Primeiro estudo do personagem.'],
            ['banner 1.jpg', 'Banner da floresta', 'Cenário do capítulo 2.'],
            ['06ac4dce65dc4bc3d44b1e8b89212af7', 'Fanart', 'Arte enviada pela comunidade.'],
            ['1154fd7c532ea260ea603a99db0d51c0', 'Fanart', 'Arte enviada pela comunidade.'],
            ['42eaa499ad4eb2bab8e315ee76c25a5d', 'Fanart', 'Arte enviada pela comunidade.'],
            ['865ece3f394cfd7097962daf8c237d69', 'Fanart', 'Arte enviada pela comunidade.'],
            ['9d014c8117f0271d62b1a2e507691be5', 'Fanart', 'Arte enviada pela comunidade.'],
            ['c2006f8f411a07bf7e399754677e003f', 'Fanart', 'Arte enviada pela comunidade.'],
        ];
        foreach ($artes as $i => [$file, $titulo, $descricao]) {
            DB::table('artes')->insert([
                'user_id' => 2 + ($i % 3), 'titulo' => $titulo, 'descricao' => $descricao,
                'status' => true, 'img_path' => $file, 'created_at' => $at(20 - $i), 'updated_at' => $at(20 - $i),
            ]);
        }

        foreach (['Capítulos', 'Teorias', 'Fanart'] as $cat) {
            DB::table('categorias')->insert(['titulo' => $cat, 'created_at' => $now, 'updated_at' => $now]);
        }

        $topicos = [
            [3, 'Teorias', 'Quem é o Deus de verdade?', 'Desde o capítulo 1 ele aparece só de costas. Acho que é alguém que já conhecemos.'],
            [2, 'Capítulos', 'Capítulo 3 chegou', 'O compilador sagrado ficou incrível. Alguém mais reparou no detalhe da última página?'],
            [4, 'Fanart', 'Postei minha versão do Sabrino', 'Está na galeria de artes. Aceito críticas!'],
            [3, 'Capítulos', 'Ordem de leitura', 'Para quem chegou agora: comecem pelo capítulo 1, as referências se acumulam.'],
        ];
        foreach ($topicos as $i => [$user, $cat, $titulo, $content]) {
            DB::table('tweets')->insert([
                'user_id' => $user, 'categoria' => $cat, 'titulo' => $titulo, 'content' => $content,
                'created_at' => $at(10 - $i * 2), 'updated_at' => $at(10 - $i * 2),
            ]);
        }

        DB::table('respostas')->insert([
            ['user_id' => 2, 'tweet_id' => 1, 'content' => 'Aposto no professor do capítulo 2.', 'created_at' => $at(9), 'updated_at' => $at(9)],
            ['user_id' => 4, 'tweet_id' => 1, 'content' => 'Ou no próprio sapo, no futuro.', 'created_at' => $at(8), 'updated_at' => $at(8)],
            ['user_id' => 3, 'tweet_id' => 3, 'content' => 'Ficou ótimo, o traço lembra o da HQ.', 'created_at' => $at(5), 'updated_at' => $at(5)],
        ]);

        DB::table('likes')->insert([
            ['user_id' => 2, 'tweet_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 4, 'tweet_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 3, 'tweet_id' => 2, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}

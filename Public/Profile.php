<?php
    session_start();
    // echo var_dump($_SESSION["loggedIn"]);
    if (!isset($_SESSION["loggedIn"])) {
        header("Location: Login.php");
    }
?>

<!doctype html>
<html lang="en">

<head>
    <title>My Profile</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="../Img/Logo_1.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Acme&display=swap" rel="stylesheet">
    <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
    <!-- Including _Bootstrap.php  -->
    <?php include "../Components/_Bootstrap.php"; ?>
    <style>
    @media (max-width : 800px) {
        .main {
            grid-template-columns: 1fr !important;
            border-radius: 0px !important;
        }

        .jumpTo {
            display: flex !important;
        }
        .tilesSection {
            /* display: none; */
            display: grid !important;
            grid-template-columns: repeat(4, 1fr) !important;
            justify-items: center !important;
            align-items: center !important;
            position: fixed !important;
            bottom: 0% !important;
            transform: translateY(100%);
            left: 0 !important;
            width: 100% !important;
            height: max-content !important;
            background: rgba(0, 0, 0) !important;
            column-gap: 3px !important;
            z-index: 3 !important;
            box-shadow: 2px 2px 18px black !important;
            transition: all 0.2s !important;
        }
        .tilesSection>a {
            padding: 2px !important;
            font-size: 15px !important;
            display: flex !important;
            justify-content: center !important;
         }

        .detailSection {
             border-radius: 0px !important;
         }
          .tileNotSelected {
            background: rgba(255, 255, 255, 0) !important;
            color: white !important;
        }

        .tilesSection>a:hover {
            background: rgba(255, 255, 255, 1) !important;
            color: black !important;
        }

    .tileSelected {
            background: rgba(255, 255, 255, 1) !important;
            color: black !important;
        }

    }

    .main {
        min-height: 97vh;
        min-width: 97vw;
        background: rgba(0, 0, 0, 0.520);
        border-radius: 20px;
        padding: 10px;
        display: grid;
        grid-template-columns: 1fr 4fr;
        column-gap: 2px;
    }

    body {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100vw;
        height: 100vh;
    }

    .tilesSection {
        height: 95vh;
        background: rgba(0, 0, 0, 0.412);
        color: white;
        padding: 10px;
        border-radius: 10px;
        padding-top: 5px;
    }

    .tilesSection>a {
        color: white;
        text-decoration: none;
        display: block;
        /* background: rgba(0, 0, 0, 0.25); */
        margin: auto;
        width: 100%;
        padding: 15px;
        margin-top: 15px;
        border-radius: 10px;
        font-size: 19px;
        font-family: 'Acme', sans-serif;
        transition: all 0.1s ease-out;
    }

    .tileNotSelected {
        background: rgba(0, 0, 0, 0.25);
    }

    .tilesSection>a:hover {
        background: rgba(0, 0, 0, 1);
    }

    .tileSelected {
        background: rgba(0, 0, 0, 1);
    }

    .detailSection {
        height: 95vh;
        background: rgba(0, 0, 0, 0.377);
        color: white;
        padding: 10px;
        border-radius: 10px;
        overflow-y: auto;
        scroll-behavior: smooth;

    }

    li {
        list-style: none;
    }
    .jumpTo{
        height: 50px;
        width: 50px;
        background: linear-gradient(-45deg,rgb(0,255,255),tomato);
        box-shadow: 2px 3px 20px black;
        border-radius: 50%;
        position: fixed;
        bottom: 0.85%;
        right: 1%;
        color: white;
        font-size: 25px;
        z-index: 5;
        padding: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s; 
        display: none;
    }
    .jumpTo > img{
        height: 100%;
        width: 100%;
    }
    </style>
</head>

<body>
    <div class="main container">
        <div class="tilesSection" id="tilesSection">
            <a href="#generalInfo" class="tilesItems tileSelected">General info </a>
            <a href="#passwords" class="tilesItems tileNotSelected">Passwords </a>
            <a href="#stats" class="tilesItems tileNotSelected">Stats </a>
            <a href="#account" class="tilesItems tileNotSelected">Account </a>
        </div>
        <div class="detailSection">
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Natus veniam reiciendis est rerum blanditiis id aut illo temporibus inventore, eum suscipit at error sunt deleniti molestias eligendi maxime reprehenderit quis. Beatae assumenda accusamus maiores fugiat quis exercitationem molestiae quaerat, neque amet. Autem, eos quam. Facilis veritatis doloribus deserunt? Minima, facilis? Accusantium quae asperiores alias enim veniam natus iure doloribus dignissimos commodi cumque laudantium illum reprehenderit animi voluptatem praesentium dolore earum mollitia, qui saepe laboriosam nam soluta excepturi nostrum? Odio itaque quae, voluptates fuga fugit nesciunt ullam et libero ut nam laborum sint tempora animi, dolorum maiores ipsa soluta nobis sapiente quaerat iure. Aspernatur tenetur adipisci sed voluptates ratione quaerat veniam nobis natus vitae quis temporibus optio ducimus, aliquid consequuntur laudantium excepturi, libero commodi nulla obcaecati. Facere, accusamus magni vel voluptates corporis incidunt eum nisi fuga ex, suscipit aspernatur dignissimos quam dolore laudantium distinctio hic error. Quod tenetur molestiae nemo temporibus.
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Repudiandae facilis eius corporis tempora blanditiis quisquam aut ut exercitationem facere ullam placeat impedit saepe natus quaerat nisi, delectus perspiciatis dignissimos doloremque suscipit quae. Ad, soluta dolores voluptatum, consequatur inventore at pariatur fugit cum rerum rem, aliquam beatae quaerat harum similique facere. Omnis commodi voluptates nobis fuga labore amet corporis blanditiis cum. Voluptas officiis qui nam delectus minus est illum? Cupiditate, quidem maxime. Assumenda, ad. Quos saepe, sint natus perferendis dolorem nulla, ipsam impedit, praesentium eum molestiae reprehenderit! Minima, omnis modi ad nihil atque sit perspiciatis alias provident consequatur reprehenderit aut odit vero cumque sint in pariatur ab, vel iure saepe animi tempora facere nostrum! Temporibus eos totam provident, ex similique mollitia inventore commodi quia. Corporis quas atque voluptate doloribus! At rerum iure voluptatem ipsa, quibusdam error laudantium alias harum quis rem porro necessitatibus adipisci nesciunt, eveniet labore vel aperiam qui dolorum, fugit sit vero vitae! Sint sed rerum quos corporis adipisci tempora ab, et nobis deserunt, asperiores pariatur eaque excepturi, voluptatem perspiciatis nihil maiores. Corporis similique consequuntur nam, nemo velit accusantium nisi quas assumenda quia deleniti. Temporibus unde laboriosam doloribus culpa excepturi, id minus veniam quos praesentium, odio harum nihil tenetur illum porro. Tempora voluptatum reiciendis blanditiis ad deleniti enim exercitationem doloribus rerum veritatis! Perspiciatis, accusamus. Quasi eligendi nam modi itaque aspernatur, necessitatibus soluta! Dolores blanditiis dolore ducimus ea earum! Impedit atque inventore sint perferendis accusamus ipsum, beatae quasi accusantium error mollitia quam consectetur alias consequuntur dolor harum voluptas possimus pariatur modi, doloremque quos reprehenderit. Temporibus vitae voluptatem repellendus! In autem sint non ipsa veniam ut error incidunt quas labore doloribus exercitationem natus atque, eius provident. Enim repudiandae velit quae totam vel assumenda quaerat optio quis fuga cum, veniam accusantium voluptas doloribus ad minus dolor expedita, laboriosam ratione! Culpa necessitatibus, deleniti magni maxime temporibus vero in atque odio ducimus. Vitae, culpa voluptas magni, rem exercitationem praesentium ad officiis doloribus repellendus, quibusdam quis! Nulla placeat qui minus ab reprehenderit et nisi, dicta sequi voluptas. Modi, impedit voluptas deleniti nulla voluptatibus quod dicta exercitationem? Numquam nihil tenetur maxime repellendus eaque dolorem quae in explicabo dignissimos possimus? Nemo, tempora. Consectetur ipsum eos debitis quod odio facere nemo, dignissimos, sapiente quisquam error vel iste voluptatibus ut, quasi deleniti minus reprehenderit culpa distinctio tenetur corrupti et assumenda architecto labore! Sapiente omnis ex aperiam dolorem fuga pariatur, debitis quae, accusamus expedita eum sit, ullam voluptatem a harum. Doloribus dolorem veniam aperiam ipsam nemo ut laudantium eligendi quisquam veritatis. Maxime aliquid aut voluptatibus animi corrupti eos, recusandae ex voluptatem qui assumenda. Temporibus, expedita eius quos, odit ipsum deserunt similique amet numquam ullam eos consequatur magni hic. Eos nisi, laboriosam debitis veritatis officiis voluptatum, culpa sit quibusdam vero ipsa porro, veniam molestiae. Ducimus magnam sequi labore suscipit ipsa recusandae impedit delectus aliquid, magni enim quisquam itaque excepturi non quas veritatis modi nesciunt! Pariatur reprehenderit natus in, laborum fugiat veniam, esse nobis ad tenetur eveniet velit odit nemo voluptatem quia accusantium dicta ducimus voluptates cupiditate molestiae nihil corrupti? Saepe, delectus distinctio dignissimos reiciendis in quos natus alias, nemo ipsum, nostrum consequatur et molestiae sequi inventore ullam eveniet voluptatibus perferendis odit sit praesentium? Culpa consequuntur, rerum hic expedita, et autem possimus eum quaerat, quos sint quam aperiam quasi illum enim voluptates. Explicabo veritatis laborum hic minima, eius asperiores mollitia exercitationem sapiente iusto nisi non doloribus ducimus facere sint consequatur est optio quod aut magni, odio cumque reiciendis! Laudantium repellat eveniet ab minima. Quibusdam quidem facilis rerum voluptatem natus aut tenetur laudantium, nemo nihil! Perspiciatis provident sint tempore corrupti illum? Officiis nobis aliquam laudantium ratione optio saepe eligendi iusto, est vero excepturi blanditiis in enim qui ipsum possimus accusantium dolor aperiam necessitatibus quas dignissimos eaque mollitia veniam nihil ab? Neque, deleniti. Neque labore quia nobis laudantium exercitationem unde id dolores, perferendis, praesentium eum hic in quod et. Nihil impedit dolorem quis placeat, sunt mollitia possimus doloribus asperiores totam quas quisquam maiores temporibus explicabo reprehenderit tempore inventore et dignissimos aliquam ipsum, eligendi sapiente. Quaerat perspiciatis consectetur doloribus vel eaque mollitia labore beatae, a quibusdam. Voluptates accusantium possimus, totam obcaecati ipsum ipsa earum asperiores unde aliquam deleniti, quaerat harum velit, assumenda maiores neque. Amet cumque, animi itaque id quasi dolor atque eveniet, quo labore, et ipsum placeat molestiae beatae perspiciatis rerum error officia aliquid natus in ab aperiam. Necessitatibus adipisci laborum, voluptates id tempora architecto eligendi iste numquam pariatur eos rerum neque doloribus reiciendis alias suscipit laudantium amet. Dolor laudantium dolore incidunt sit nulla impedit in sint fuga itaque modi odio facere repellat quaerat recusandae voluptas, rerum error cum magni! Deleniti, libero enim eius dignissimos sit assumenda aut autem. Quos, est aut quidem vitae architecto ipsum explicabo expedita maxime sequi hic modi recusandae doloremque quas. Labore, explicabo qui, rerum sit officia odit fugit veniam, reprehenderit quisquam fugiat mollitia itaque? Hic pariatur nobis consectetur ducimus fuga, officiis animi ab sequi ipsum sint numquam quo, aliquam facere nulla mollitia praesentium doloremque provident assumenda. Sit necessitatibus ab tempora. Perspiciatis eius provident voluptate rem non cumque a, placeat dolores, itaque porro ea. Est fuga placeat, minima, atque maxime, dolorem sit nostrum eius ex harum illo maiores! Suscipit, dolore! Corrupti asperiores perferendis facilis vel, commodi nesciunt ullam omnis, recusandae alias nobis, deleniti dolorum! Maxime recusandae doloremque enim dolore. Quas itaque illo libero dolorum nam non, facilis perspiciatis aut, adipisci sequi deleniti culpa accusantium reiciendis voluptatem quo harum porro at recusandae laboriosam similique ab expedita eum! Vero velit iure dignissimos amet perspiciatis nesciunt expedita earum aspernatur. Enim, consequuntur modi. Reprehenderit maxime facilis ad. Qui doloremque pariatur, fugiat, omnis numquam illo exercitationem quia distinctio cupiditate, vel neque voluptate at saepe. Alias voluptate harum dolorem minus! Blanditiis expedita, beatae laborum voluptatum nostrum quae velit ut suscipit repellendus laudantium nemo nobis sint, impedit nesciunt corporis eius necessitatibus numquam odit reprehenderit sit consectetur! Perspiciatis quos fugit cumque sed nam voluptates vel praesentium corrupti enim accusamus mollitia pariatur incidunt, maxime deleniti explicabo necessitatibus cupiditate, laborum repudiandae aut sunt adipisci et natus! Numquam est magni sunt consequuntur facere illo nemo dolor rem non a, asperiores sed!
            <div id="generalInfo">
                generalInfo
            </div>
           Lorem ipsum dolor sit amet consectetur adipisicing elit. Natus veniam reiciendis est rerum blanditiis id aut illo temporibus inventore, eum suscipit at error sunt deleniti molestias eligendi maxime reprehenderit quis. Beatae assumenda accusamus maiores fugiat quis exercitationem molestiae quaerat, neque amet. Autem, eos quam. Facilis veritatis doloribus deserunt? Minima, facilis? Accusantium quae asperiores alias enim veniam natus iure doloribus dignissimos commodi cumque laudantium illum reprehenderit animi voluptatem praesentium dolore earum mollitia, qui saepe laboriosam nam soluta excepturi nostrum? Odio itaque quae, voluptates fuga fugit nesciunt ullam et libero ut nam laborum sint tempora animi, dolorum maiores ipsa soluta nobis sapiente quaerat iure. Aspernatur tenetur adipisci sed voluptates ratione quaerat veniam nobis natus vitae quis temporibus optio ducimus, aliquid consequuntur laudantium excepturi, libero commodi nulla obcaecati. Facere, accusamus magni vel voluptates corporis incidunt eum nisi fuga ex, suscipit aspernatur dignissimos quam dolore laudantium distinctio hic error. Quod tenetur molestiae nemo temporibus.
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Repudiandae facilis eius corporis tempora blanditiis quisquam aut ut exercitationem facere ullam placeat impedit saepe natus quaerat nisi, delectus perspiciatis dignissimos doloremque suscipit quae. Ad, soluta dolores voluptatum, consequatur inventore at pariatur fugit cum rerum rem, aliquam beatae quaerat harum similique facere. Omnis commodi voluptates nobis fuga labore amet corporis blanditiis cum. Voluptas officiis qui nam delectus minus est illum? Cupiditate, quidem maxime. Assumenda, ad. Quos saepe, sint natus perferendis dolorem nulla, ipsam impedit, praesentium eum molestiae reprehenderit! Minima, omnis modi ad nihil atque sit perspiciatis alias provident consequatur reprehenderit aut odit vero cumque sint in pariatur ab, vel iure saepe animi tempora facere nostrum! Temporibus eos totam provident, ex similique mollitia inventore commodi quia. Corporis quas atque voluptate doloribus! At rerum iure voluptatem ipsa, quibusdam error laudantium alias harum quis rem porro necessitatibus adipisci nesciunt, eveniet labore vel aperiam qui dolorum, fugit sit vero vitae! Sint sed rerum quos corporis adipisci tempora ab, et nobis deserunt, asperiores pariatur eaque excepturi, voluptatem perspiciatis nihil maiores. Corporis similique consequuntur nam, nemo velit accusantium nisi quas assumenda quia deleniti. Temporibus unde laboriosam doloribus culpa excepturi, id minus veniam quos praesentium, odio harum nihil tenetur illum porro. Tempora voluptatum reiciendis blanditiis ad deleniti enim exercitationem doloribus rerum veritatis! Perspiciatis, accusamus. Quasi eligendi nam modi itaque aspernatur, necessitatibus soluta! Dolores blanditiis dolore ducimus ea earum! Impedit atque inventore sint perferendis accusamus ipsum, beatae quasi accusantium error mollitia quam consectetur alias consequuntur dolor harum voluptas possimus pariatur modi, doloremque quos reprehenderit. Temporibus vitae voluptatem repellendus! In autem sint non ipsa veniam ut error incidunt quas labore doloribus exercitationem natus atque, eius provident. Enim repudiandae velit quae totam vel assumenda quaerat optio quis fuga cum, veniam accusantium voluptas doloribus ad minus dolor expedita, laboriosam ratione! Culpa necessitatibus, deleniti magni maxime temporibus vero in atque odio ducimus. Vitae, culpa voluptas magni, rem exercitationem praesentium ad officiis doloribus repellendus, quibusdam quis! Nulla placeat qui minus ab reprehenderit et nisi, dicta sequi voluptas. Modi, impedit voluptas deleniti nulla voluptatibus quod dicta exercitationem? Numquam nihil tenetur maxime repellendus eaque dolorem quae in explicabo dignissimos possimus? Nemo, tempora. Consectetur ipsum eos debitis quod odio facere nemo, dignissimos, sapiente quisquam error vel iste voluptatibus ut, quasi deleniti minus reprehenderit culpa distinctio tenetur corrupti et assumenda architecto labore! Sapiente omnis ex aperiam dolorem fuga pariatur, debitis quae, accusamus expedita eum sit, ullam voluptatem a harum. Doloribus dolorem veniam aperiam ipsam nemo ut laudantium eligendi quisquam veritatis. Maxime aliquid aut voluptatibus animi corrupti eos, recusandae ex voluptatem qui assumenda. Temporibus, expedita eius quos, odit ipsum deserunt similique amet numquam ullam eos consequatur magni hic. Eos nisi, laboriosam debitis veritatis officiis voluptatum, culpa sit quibusdam vero ipsa porro, veniam molestiae. Ducimus magnam sequi labore suscipit ipsa recusandae impedit delectus aliquid, magni enim quisquam itaque excepturi non quas veritatis modi nesciunt! Pariatur reprehenderit natus in, laborum fugiat veniam, esse nobis ad tenetur eveniet velit odit nemo voluptatem quia accusantium dicta ducimus voluptates cupiditate molestiae nihil corrupti? Saepe, delectus distinctio dignissimos reiciendis in quos natus alias, nemo ipsum, nostrum consequatur et molestiae sequi inventore ullam eveniet voluptatibus perferendis odit sit praesentium? Culpa consequuntur, rerum hic expedita, et autem possimus eum quaerat, quos sint quam aperiam quasi illum enim voluptates. Explicabo veritatis laborum hic minima, eius asperiores mollitia exercitationem sapiente iusto nisi non doloribus ducimus facere sint consequatur est optio quod aut magni, odio cumque reiciendis! Laudantium repellat eveniet ab minima. Quibusdam quidem facilis rerum voluptatem natus aut tenetur laudantium, nemo nihil! Perspiciatis provident sint tempore corrupti illum? Officiis nobis aliquam laudantium ratione optio saepe eligendi iusto, est vero excepturi blanditiis in enim qui ipsum possimus accusantium dolor aperiam necessitatibus quas dignissimos eaque mollitia veniam nihil ab? Neque, deleniti. Neque labore quia nobis laudantium exercitationem unde id dolores, perferendis, praesentium eum hic in quod et. Nihil impedit dolorem quis placeat, sunt mollitia possimus doloribus asperiores totam quas quisquam maiores temporibus explicabo reprehenderit tempore inventore et dignissimos aliquam ipsum, eligendi sapiente. Quaerat perspiciatis consectetur doloribus vel eaque mollitia labore beatae, a quibusdam. Voluptates accusantium possimus, totam obcaecati ipsum ipsa earum asperiores unde aliquam deleniti, quaerat harum velit, assumenda maiores neque. Amet cumque, animi itaque id quasi dolor atque eveniet, quo labore, et ipsum placeat molestiae beatae perspiciatis rerum error officia aliquid natus in ab aperiam. Necessitatibus adipisci laborum, voluptates id tempora architecto eligendi iste numquam pariatur eos rerum neque doloribus reiciendis alias suscipit laudantium amet. Dolor laudantium dolore incidunt sit nulla impedit in sint fuga itaque modi odio facere repellat quaerat recusandae voluptas, rerum error cum magni! Deleniti, libero enim eius dignissimos sit assumenda aut autem. Quos, est aut quidem vitae architecto ipsum explicabo expedita maxime sequi hic modi recusandae doloremque quas. Labore, explicabo qui, rerum sit officia odit fugit veniam, reprehenderit quisquam fugiat mollitia itaque? Hic pariatur nobis consectetur ducimus fuga, officiis animi ab sequi ipsum sint numquam quo, aliquam facere nulla mollitia praesentium doloremque provident assumenda. Sit necessitatibus ab tempora. Perspiciatis eius provident voluptate rem non cumque a, placeat dolores, itaque porro ea. Est fuga placeat, minima, atque maxime, dolorem sit nostrum eius ex harum illo maiores! Suscipit, dolore! Corrupti asperiores perferendis facilis vel, commodi nesciunt ullam omnis, recusandae alias nobis, deleniti dolorum! Maxime recusandae doloremque enim dolore. Quas itaque illo libero dolorum nam non, facilis perspiciatis aut, adipisci sequi deleniti culpa accusantium reiciendis voluptatem quo harum porro at recusandae laboriosam similique ab expedita eum! Vero velit iure dignissimos amet perspiciatis nesciunt expedita earum aspernatur. Enim, consequuntur modi. Reprehenderit maxime facilis ad. Qui doloremque pariatur, fugiat, omnis numquam illo exercitationem quia distinctio cupiditate, vel neque voluptate at saepe. Alias voluptate harum dolorem minus! Blanditiis expedita, beatae laborum voluptatum nostrum quae velit ut suscipit repellendus laudantium nemo nobis sint, impedit nesciunt corporis eius necessitatibus numquam odit reprehenderit sit consectetur! Perspiciatis quos fugit cumque sed nam voluptates vel praesentium corrupti enim accusamus mollitia pariatur incidunt, maxime deleniti explicabo necessitatibus cupiditate, laborum repudiandae aut sunt adipisci et natus! Numquam est magni sunt consequuntur facere illo nemo dolor rem non a, asperiores sed!
            <div id="passwords">
                passwords
            </div>
           Lorem ipsum dolor sit amet consectetur adipisicing elit. Natus veniam reiciendis est rerum blanditiis id aut illo temporibus inventore, eum suscipit at error sunt deleniti molestias eligendi maxime reprehenderit quis. Beatae assumenda accusamus maiores fugiat quis exercitationem molestiae quaerat, neque amet. Autem, eos quam. Facilis veritatis doloribus deserunt? Minima, facilis? Accusantium quae asperiores alias enim veniam natus iure doloribus dignissimos commodi cumque laudantium illum reprehenderit animi voluptatem praesentium dolore earum mollitia, qui saepe laboriosam nam soluta excepturi nostrum? Odio itaque quae, voluptates fuga fugit nesciunt ullam et libero ut nam laborum sint tempora animi, dolorum maiores ipsa soluta nobis sapiente quaerat iure. Aspernatur tenetur adipisci sed voluptates ratione quaerat veniam nobis natus vitae quis temporibus optio ducimus, aliquid consequuntur laudantium excepturi, libero commodi nulla obcaecati. Facere, accusamus magni vel voluptates corporis incidunt eum nisi fuga ex, suscipit aspernatur dignissimos quam dolore laudantium distinctio hic error. Quod tenetur molestiae nemo temporibus.
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Repudiandae facilis eius corporis tempora blanditiis quisquam aut ut exercitationem facere ullam placeat impedit saepe natus quaerat nisi, delectus perspiciatis dignissimos doloremque suscipit quae. Ad, soluta dolores voluptatum, consequatur inventore at pariatur fugit cum rerum rem, aliquam beatae quaerat harum similique facere. Omnis commodi voluptates nobis fuga labore amet corporis blanditiis cum. Voluptas officiis qui nam delectus minus est illum? Cupiditate, quidem maxime. Assumenda, ad. Quos saepe, sint natus perferendis dolorem nulla, ipsam impedit, praesentium eum molestiae reprehenderit! Minima, omnis modi ad nihil atque sit perspiciatis alias provident consequatur reprehenderit aut odit vero cumque sint in pariatur ab, vel iure saepe animi tempora facere nostrum! Temporibus eos totam provident, ex similique mollitia inventore commodi quia. Corporis quas atque voluptate doloribus! At rerum iure voluptatem ipsa, quibusdam error laudantium alias harum quis rem porro necessitatibus adipisci nesciunt, eveniet labore vel aperiam qui dolorum, fugit sit vero vitae! Sint sed rerum quos corporis adipisci tempora ab, et nobis deserunt, asperiores pariatur eaque excepturi, voluptatem perspiciatis nihil maiores. Corporis similique consequuntur nam, nemo velit accusantium nisi quas assumenda quia deleniti. Temporibus unde laboriosam doloribus culpa excepturi, id minus veniam quos praesentium, odio harum nihil tenetur illum porro. Tempora voluptatum reiciendis blanditiis ad deleniti enim exercitationem doloribus rerum veritatis! Perspiciatis, accusamus. Quasi eligendi nam modi itaque aspernatur, necessitatibus soluta! Dolores blanditiis dolore ducimus ea earum! Impedit atque inventore sint perferendis accusamus ipsum, beatae quasi accusantium error mollitia quam consectetur alias consequuntur dolor harum voluptas possimus pariatur modi, doloremque quos reprehenderit. Temporibus vitae voluptatem repellendus! In autem sint non ipsa veniam ut error incidunt quas labore doloribus exercitationem natus atque, eius provident. Enim repudiandae velit quae totam vel assumenda quaerat optio quis fuga cum, veniam accusantium voluptas doloribus ad minus dolor expedita, laboriosam ratione! Culpa necessitatibus, deleniti magni maxime temporibus vero in atque odio ducimus. Vitae, culpa voluptas magni, rem exercitationem praesentium ad officiis doloribus repellendus, quibusdam quis! Nulla placeat qui minus ab reprehenderit et nisi, dicta sequi voluptas. Modi, impedit voluptas deleniti nulla voluptatibus quod dicta exercitationem? Numquam nihil tenetur maxime repellendus eaque dolorem quae in explicabo dignissimos possimus? Nemo, tempora. Consectetur ipsum eos debitis quod odio facere nemo, dignissimos, sapiente quisquam error vel iste voluptatibus ut, quasi deleniti minus reprehenderit culpa distinctio tenetur corrupti et assumenda architecto labore! Sapiente omnis ex aperiam dolorem fuga pariatur, debitis quae, accusamus expedita eum sit, ullam voluptatem a harum. Doloribus dolorem veniam aperiam ipsam nemo ut laudantium eligendi quisquam veritatis. Maxime aliquid aut voluptatibus animi corrupti eos, recusandae ex voluptatem qui assumenda. Temporibus, expedita eius quos, odit ipsum deserunt similique amet numquam ullam eos consequatur magni hic. Eos nisi, laboriosam debitis veritatis officiis voluptatum, culpa sit quibusdam vero ipsa porro, veniam molestiae. Ducimus magnam sequi labore suscipit ipsa recusandae impedit delectus aliquid, magni enim quisquam itaque excepturi non quas veritatis modi nesciunt! Pariatur reprehenderit natus in, laborum fugiat veniam, esse nobis ad tenetur eveniet velit odit nemo voluptatem quia accusantium dicta ducimus voluptates cupiditate molestiae nihil corrupti? Saepe, delectus distinctio dignissimos reiciendis in quos natus alias, nemo ipsum, nostrum consequatur et molestiae sequi inventore ullam eveniet voluptatibus perferendis odit sit praesentium? Culpa consequuntur, rerum hic expedita, et autem possimus eum quaerat, quos sint quam aperiam quasi illum enim voluptates. Explicabo veritatis laborum hic minima, eius asperiores mollitia exercitationem sapiente iusto nisi non doloribus ducimus facere sint consequatur est optio quod aut magni, odio cumque reiciendis! Laudantium repellat eveniet ab minima. Quibusdam quidem facilis rerum voluptatem natus aut tenetur laudantium, nemo nihil! Perspiciatis provident sint tempore corrupti illum? Officiis nobis aliquam laudantium ratione optio saepe eligendi iusto, est vero excepturi blanditiis in enim qui ipsum possimus accusantium dolor aperiam necessitatibus quas dignissimos eaque mollitia veniam nihil ab? Neque, deleniti. Neque labore quia nobis laudantium exercitationem unde id dolores, perferendis, praesentium eum hic in quod et. Nihil impedit dolorem quis placeat, sunt mollitia possimus doloribus asperiores totam quas quisquam maiores temporibus explicabo reprehenderit tempore inventore et dignissimos aliquam ipsum, eligendi sapiente. Quaerat perspiciatis consectetur doloribus vel eaque mollitia labore beatae, a quibusdam. Voluptates accusantium possimus, totam obcaecati ipsum ipsa earum asperiores unde aliquam deleniti, quaerat harum velit, assumenda maiores neque. Amet cumque, animi itaque id quasi dolor atque eveniet, quo labore, et ipsum placeat molestiae beatae perspiciatis rerum error officia aliquid natus in ab aperiam. Necessitatibus adipisci laborum, voluptates id tempora architecto eligendi iste numquam pariatur eos rerum neque doloribus reiciendis alias suscipit laudantium amet. Dolor laudantium dolore incidunt sit nulla impedit in sint fuga itaque modi odio facere repellat quaerat recusandae voluptas, rerum error cum magni! Deleniti, libero enim eius dignissimos sit assumenda aut autem. Quos, est aut quidem vitae architecto ipsum explicabo expedita maxime sequi hic modi recusandae doloremque quas. Labore, explicabo qui, rerum sit officia odit fugit veniam, reprehenderit quisquam fugiat mollitia itaque? Hic pariatur nobis consectetur ducimus fuga, officiis animi ab sequi ipsum sint numquam quo, aliquam facere nulla mollitia praesentium doloremque provident assumenda. Sit necessitatibus ab tempora. Perspiciatis eius provident voluptate rem non cumque a, placeat dolores, itaque porro ea. Est fuga placeat, minima, atque maxime, dolorem sit nostrum eius ex harum illo maiores! Suscipit, dolore! Corrupti asperiores perferendis facilis vel, commodi nesciunt ullam omnis, recusandae alias nobis, deleniti dolorum! Maxime recusandae doloremque enim dolore. Quas itaque illo libero dolorum nam non, facilis perspiciatis aut, adipisci sequi deleniti culpa accusantium reiciendis voluptatem quo harum porro at recusandae laboriosam similique ab expedita eum! Vero velit iure dignissimos amet perspiciatis nesciunt expedita earum aspernatur. Enim, consequuntur modi. Reprehenderit maxime facilis ad. Qui doloremque pariatur, fugiat, omnis numquam illo exercitationem quia distinctio cupiditate, vel neque voluptate at saepe. Alias voluptate harum dolorem minus! Blanditiis expedita, beatae laborum voluptatum nostrum quae velit ut suscipit repellendus laudantium nemo nobis sint, impedit nesciunt corporis eius necessitatibus numquam odit reprehenderit sit consectetur! Perspiciatis quos fugit cumque sed nam voluptates vel praesentium corrupti enim accusamus mollitia pariatur incidunt, maxime deleniti explicabo necessitatibus cupiditate, laborum repudiandae aut sunt adipisci et natus! Numquam est magni sunt consequuntur facere illo nemo dolor rem non a, asperiores sed!
            <div id="stats">
                stats
            </div>
           Lorem ipsum dolor sit amet consectetur adipisicing elit. Natus veniam reiciendis est rerum blanditiis id aut illo temporibus inventore, eum suscipit at error sunt deleniti molestias eligendi maxime reprehenderit quis. Beatae assumenda accusamus maiores fugiat quis exercitationem molestiae quaerat, neque amet. Autem, eos quam. Facilis veritatis doloribus deserunt? Minima, facilis? Accusantium quae asperiores alias enim veniam natus iure doloribus dignissimos commodi cumque laudantium illum reprehenderit animi voluptatem praesentium dolore earum mollitia, qui saepe laboriosam nam soluta excepturi nostrum? Odio itaque quae, voluptates fuga fugit nesciunt ullam et libero ut nam laborum sint tempora animi, dolorum maiores ipsa soluta nobis sapiente quaerat iure. Aspernatur tenetur adipisci sed voluptates ratione quaerat veniam nobis natus vitae quis temporibus optio ducimus, aliquid consequuntur laudantium excepturi, libero commodi nulla obcaecati. Facere, accusamus magni vel voluptates corporis incidunt eum nisi fuga ex, suscipit aspernatur dignissimos quam dolore laudantium distinctio hic error. Quod tenetur molestiae nemo temporibus.
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Repudiandae facilis eius corporis tempora blanditiis quisquam aut ut exercitationem facere ullam placeat impedit saepe natus quaerat nisi, delectus perspiciatis dignissimos doloremque suscipit quae. Ad, soluta dolores voluptatum, consequatur inventore at pariatur fugit cum rerum rem, aliquam beatae quaerat harum similique facere. Omnis commodi voluptates nobis fuga labore amet corporis blanditiis cum. Voluptas officiis qui nam delectus minus est illum? Cupiditate, quidem maxime. Assumenda, ad. Quos saepe, sint natus perferendis dolorem nulla, ipsam impedit, praesentium eum molestiae reprehenderit! Minima, omnis modi ad nihil atque sit perspiciatis alias provident consequatur reprehenderit aut odit vero cumque sint in pariatur ab, vel iure saepe animi tempora facere nostrum! Temporibus eos totam provident, ex similique mollitia inventore commodi quia. Corporis quas atque voluptate doloribus! At rerum iure voluptatem ipsa, quibusdam error laudantium alias harum quis rem porro necessitatibus adipisci nesciunt, eveniet labore vel aperiam qui dolorum, fugit sit vero vitae! Sint sed rerum quos corporis adipisci tempora ab, et nobis deserunt, asperiores pariatur eaque excepturi, voluptatem perspiciatis nihil maiores. Corporis similique consequuntur nam, nemo velit accusantium nisi quas assumenda quia deleniti. Temporibus unde laboriosam doloribus culpa excepturi, id minus veniam quos praesentium, odio harum nihil tenetur illum porro. Tempora voluptatum reiciendis blanditiis ad deleniti enim exercitationem doloribus rerum veritatis! Perspiciatis, accusamus. Quasi eligendi nam modi itaque aspernatur, necessitatibus soluta! Dolores blanditiis dolore ducimus ea earum! Impedit atque inventore sint perferendis accusamus ipsum, beatae quasi accusantium error mollitia quam consectetur alias consequuntur dolor harum voluptas possimus pariatur modi, doloremque quos reprehenderit. Temporibus vitae voluptatem repellendus! In autem sint non ipsa veniam ut error incidunt quas labore doloribus exercitationem natus atque, eius provident. Enim repudiandae velit quae totam vel assumenda quaerat optio quis fuga cum, veniam accusantium voluptas doloribus ad minus dolor expedita, laboriosam ratione! Culpa necessitatibus, deleniti magni maxime temporibus vero in atque odio ducimus. Vitae, culpa voluptas magni, rem exercitationem praesentium ad officiis doloribus repellendus, quibusdam quis! Nulla placeat qui minus ab reprehenderit et nisi, dicta sequi voluptas. Modi, impedit voluptas deleniti nulla voluptatibus quod dicta exercitationem? Numquam nihil tenetur maxime repellendus eaque dolorem quae in explicabo dignissimos possimus? Nemo, tempora. Consectetur ipsum eos debitis quod odio facere nemo, dignissimos, sapiente quisquam error vel iste voluptatibus ut, quasi deleniti minus reprehenderit culpa distinctio tenetur corrupti et assumenda architecto labore! Sapiente omnis ex aperiam dolorem fuga pariatur, debitis quae, accusamus expedita eum sit, ullam voluptatem a harum. Doloribus dolorem veniam aperiam ipsam nemo ut laudantium eligendi quisquam veritatis. Maxime aliquid aut voluptatibus animi corrupti eos, recusandae ex voluptatem qui assumenda. Temporibus, expedita eius quos, odit ipsum deserunt similique amet numquam ullam eos consequatur magni hic. Eos nisi, laboriosam debitis veritatis officiis voluptatum, culpa sit quibusdam vero ipsa porro, veniam molestiae. Ducimus magnam sequi labore suscipit ipsa recusandae impedit delectus aliquid, magni enim quisquam itaque excepturi non quas veritatis modi nesciunt! Pariatur reprehenderit natus in, laborum fugiat veniam, esse nobis ad tenetur eveniet velit odit nemo voluptatem quia accusantium dicta ducimus voluptates cupiditate molestiae nihil corrupti? Saepe, delectus distinctio dignissimos reiciendis in quos natus alias, nemo ipsum, nostrum consequatur et molestiae sequi inventore ullam eveniet voluptatibus perferendis odit sit praesentium? Culpa consequuntur, rerum hic expedita, et autem possimus eum quaerat, quos sint quam aperiam quasi illum enim voluptates. Explicabo veritatis laborum hic minima, eius asperiores mollitia exercitationem sapiente iusto nisi non doloribus ducimus facere sint consequatur est optio quod aut magni, odio cumque reiciendis! Laudantium repellat eveniet ab minima. Quibusdam quidem facilis rerum voluptatem natus aut tenetur laudantium, nemo nihil! Perspiciatis provident sint tempore corrupti illum? Officiis nobis aliquam laudantium ratione optio saepe eligendi iusto, est vero excepturi blanditiis in enim qui ipsum possimus accusantium dolor aperiam necessitatibus quas dignissimos eaque mollitia veniam nihil ab? Neque, deleniti. Neque labore quia nobis laudantium exercitationem unde id dolores, perferendis, praesentium eum hic in quod et. Nihil impedit dolorem quis placeat, sunt mollitia possimus doloribus asperiores totam quas quisquam maiores temporibus explicabo reprehenderit tempore inventore et dignissimos aliquam ipsum, eligendi sapiente. Quaerat perspiciatis consectetur doloribus vel eaque mollitia labore beatae, a quibusdam. Voluptates accusantium possimus, totam obcaecati ipsum ipsa earum asperiores unde aliquam deleniti, quaerat harum velit, assumenda maiores neque. Amet cumque, animi itaque id quasi dolor atque eveniet, quo labore, et ipsum placeat molestiae beatae perspiciatis rerum error officia aliquid natus in ab aperiam. Necessitatibus adipisci laborum, voluptates id tempora architecto eligendi iste numquam pariatur eos rerum neque doloribus reiciendis alias suscipit laudantium amet. Dolor laudantium dolore incidunt sit nulla impedit in sint fuga itaque modi odio facere repellat quaerat recusandae voluptas, rerum error cum magni! Deleniti, libero enim eius dignissimos sit assumenda aut autem. Quos, est aut quidem vitae architecto ipsum explicabo expedita maxime sequi hic modi recusandae doloremque quas. Labore, explicabo qui, rerum sit officia odit fugit veniam, reprehenderit quisquam fugiat mollitia itaque? Hic pariatur nobis consectetur ducimus fuga, officiis animi ab sequi ipsum sint numquam quo, aliquam facere nulla mollitia praesentium doloremque provident assumenda. Sit necessitatibus ab tempora. Perspiciatis eius provident voluptate rem non cumque a, placeat dolores, itaque porro ea. Est fuga placeat, minima, atque maxime, dolorem sit nostrum eius ex harum illo maiores! Suscipit, dolore! Corrupti asperiores perferendis facilis vel, commodi nesciunt ullam omnis, recusandae alias nobis, deleniti dolorum! Maxime recusandae doloremque enim dolore. Quas itaque illo libero dolorum nam non, facilis perspiciatis aut, adipisci sequi deleniti culpa accusantium reiciendis voluptatem quo harum porro at recusandae laboriosam similique ab expedita eum! Vero velit iure dignissimos amet perspiciatis nesciunt expedita earum aspernatur. Enim, consequuntur modi. Reprehenderit maxime facilis ad. Qui doloremque pariatur, fugiat, omnis numquam illo exercitationem quia distinctio cupiditate, vel neque voluptate at saepe. Alias voluptate harum dolorem minus! Blanditiis expedita, beatae laborum voluptatum nostrum quae velit ut suscipit repellendus laudantium nemo nobis sint, impedit nesciunt corporis eius necessitatibus numquam odit reprehenderit sit consectetur! Perspiciatis quos fugit cumque sed nam voluptates vel praesentium corrupti enim accusamus mollitia pariatur incidunt, maxime deleniti explicabo necessitatibus cupiditate, laborum repudiandae aut sunt adipisci et natus! Numquam est magni sunt consequuntur facere illo nemo dolor rem non a, asperiores sed!
            <div id="account">
               account
            <!-- <div class="temp"> </div> <img class="temppimg" src="../Img/jumpTo.svg" alt=""> -->
            <div id="jumpTo" class="jumpTo">
                <!-- &#8631; -->
                <img src="../Img/jumpTo.svg" alt="">
            </div>
        </div>
    </div>
    </div>

</body>
<script>
    // Grabbing the elements
    let tilesItems = document.getElementsByClassName("tilesItems");
    let tilesSection = document.getElementById("tilesSection");
    let jumpTo = document.getElementById("jumpTo");

    // Hovering to the tile Selected
Array.from(tilesItems).forEach(tile => {
    tile.addEventListener("click", (e) => {
        // Looping the array for unselecting the tile
        Array.from(tilesItems).forEach(tile => {
            tile.classList.remove("tileSelected");
            //   tile.classList.remove("tileNotSelected");
            tile.classList.add("tileNotSelected");
        });
        e.target.classList.remove("tileNotSelected");
        e.target.classList.add("tileSelected");
        // console.log(e.target.innerText);
    });
    // console.log(tile.innerText);
});

jumpTo.addEventListener("click",()=>{
    if(jumpTo.style.bottom != "5.8%"){
        jumpTo.style.bottom = "5.8%";
        tilesSection.style.transform = "translateY(0)";
        // transform: translateY(100%);
    }
    else {
        jumpTo.style.bottom = "0.85%";
        tilesSection.style.transform = "translateY(100%)";
    }
})
</script>

</html>
-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 11, 2024 at 03:31 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dl`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Novel', 'novel', '2024-03-09 18:12:07', '2024-03-09 18:12:07'),
(2, 'Story', 'story', '2024-03-09 18:12:29', '2024-03-09 18:12:29'),
(3, 'Web Programming', 'web-programming', '2024-03-09 18:12:37', '2024-03-09 18:12:37'),
(4, 'Data Analyst', 'data-analyst', '2024-03-09 18:12:57', '2024-03-09 18:12:57'),
(5, 'Personal', 'pesonal', '2024-03-09 18:13:16', '2024-03-09 18:13:27'),
(6, 'Horor', 'hoor', '2024-03-09 20:09:27', '2024-03-09 20:09:27');

-- --------------------------------------------------------

--
-- Stand-in structure for view `datasementara`
-- (See below for the actual view)
--
CREATE TABLE `datasementara` (
`user_id` bigint(20) unsigned
,`post_id` bigint(20) unsigned
,`tanggal_peminjam` date
,`tanggal_pengembalian` date
,`status_peminjaman` enum('proses','terpinjam')
);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `koleksi_pribadis`
--

CREATE TABLE `koleksi_pribadis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `koleksi_pribadis`
--

INSERT INTO `koleksi_pribadis` (`id`, `user_id`, `post_id`, `category_id`, `keterangan`, `created_at`, `updated_at`) VALUES
(3, 3, 10, 6, 'favorite', '2024-03-09 20:15:42', '2024-03-09 20:15:42'),
(4, 2, 6, 1, 'favorite', '2024-03-10 07:34:13', '2024-03-10 07:34:13'),
(5, 2, 10, 6, 'favorite', '2024-03-10 07:34:18', '2024-03-10 07:34:18');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2023_12_08_090450_create_posts_table', 1),
(6, '2023_12_08_124801_create_categories_table', 1),
(7, '2023_12_27_102255_add_data_to_users_table', 1),
(8, '2024_01_05_025639_add_foto_to_users', 1),
(9, '2024_01_12_133732_create_ulasans_table', 1),
(10, '2024_01_16_012743_create_peminjams_table', 1),
(11, '2024_02_11_004714_create_koleksi_pribadis_table', 1),
(12, '2024_03_04_234618_create_ulasan_aplikasis_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `peminjams`
--

CREATE TABLE `peminjams` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_peminjam` date NOT NULL,
  `tanggal_pengembalian` date NOT NULL,
  `status_peminjaman` enum('proses','terpinjam') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `peminjams`
--

INSERT INTO `peminjams` (`id`, `user_id`, `post_id`, `tanggal_peminjam`, `tanggal_pengembalian`, `status_peminjaman`, `created_at`, `updated_at`) VALUES
(2, 2, 10, '2024-03-10', '2024-03-15', 'terpinjam', '2024-03-09 20:12:51', '2024-03-09 20:16:37'),
(3, 2, 6, '2024-03-10', '2024-03-15', 'terpinjam', '2024-03-09 20:13:17', '2024-03-09 20:16:40'),
(4, 3, 10, '2024-03-10', '2024-03-15', 'terpinjam', '2024-03-09 20:15:22', '2024-03-09 20:16:10');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `excerpt` text NOT NULL,
  `body` text NOT NULL,
  `stok` int(11) NOT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `category_id`, `user_id`, `title`, `slug`, `image`, `excerpt`, `body`, `stok`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'My Heart', 'my-heart', 'post-images/kdyCArBcTctcHaPIVYmr75E2hguiffMPsSshx3R8.png', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem molestiae consequatur animi. Laborum ex qui esse perferendis repellat dolore, id sapiente! Et earum inventore minus veritatis, omnis...', '<div>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem molestiae consequatur animi. Laborum ex qui esse perferendis repellat dolore, id sapiente! Et earum inventore minus veritatis, omnis tempora nulla provident enim quisquam dignissimos eum nihil, impedit natus autem repudiandae officia asperiores illo facilis officiis, iure modi molestias dolore in! Consequatur dolore blanditiis placeat expedita? Dolorem cum a nulla, sunt repudiandae quisquam hic tempora. Libero pariatur sint provident aperiam distinctio ex tenetur minus, ipsa ipsum dolor, deserunt officia nostrum rem sunt quisquam. Saepe nemo voluptates reiciendis doloribus odio necessitatibus, rem, quasi iusto deserunt nostrum soluta officiis</div><div><br></div><div>quae tenetur dicta optio? Quis tempore sapiente est? Nihil id nostrum iste quasi aspernatur delectus cupiditate dolor assumenda doloribus, ipsum reiciendis aut iusto necessitatibus eum nisi dolorum accusantium voluptate saepe officia. Dolores dicta, veniam, eius, omnis hic repellendus officia error dolorem aspernatur quaerat dolor labore illum nulla rerum facilis numquam ab tenetur maiores deserunt quidem reiciendis sapiente? Vel voluptas architecto omnis explicabo ipsum harum, dicta laborum, debitis sequi, ratione commodi! Quam ad laborum provident nulla? Pariatur accusantium cum provident eos assumenda, praesentium excepturi libero officiis. Fugit, odit nihil quasi alias non quo saepe cupiditate fuga consequuntur architecto ipsum, sint quod fugiat debitis hic accusantium accusamus dignissimos adipisci recusandae. Consequuntur sint minus praesentium&nbsp;</div><div><br></div><div>cumque sit facilis magni! Aperiam reiciendis nesciunt eius praesentium nemo asperiores sunt aspernatur placeat voluptates sapiente quos obcaecati earum voluptas repellat nobis porro impedit tempore, suscipit sed quisquam deserunt beatae. Autem dignissimos iure quisquam nesciunt aspernatur qui fugiat enim velit dicta aut cupiditate odio nulla, molestiae voluptatum impedit laboriosam aperiam placeat ratione totam doloribus sed! A, cum. Deserunt, error sunt cumque doloribus sit distinctio earum recusandae quam mollitia obcaecati nemo in ab, reiciendis nulla totam aliquam hic odio vero inventore porro repudiandae quod quasi. Omnis veniam blanditiis dolore sed eaque vel cumque ab?</div>', 155, NULL, '2024-03-09 18:15:08', '2024-03-09 18:15:08'),
(2, 1, 1, 'Ladang yang tandus', 'ladang-yang', 'post-images/bMsvsaMzmNv4XJYBOBYGdpLIolpFHqqROS4BE1xz.png', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem molestiae consequatur animi. Laborum ex qui esse perferendis repellat dolore, id sapiente! Et earum inventore minus veritatis, omnis...', '<div>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem molestiae consequatur animi. Laborum ex qui esse perferendis repellat dolore, id sapiente! Et earum inventore minus veritatis, omnis tempora nulla provident enim quisquam dignissimos eum nihil, impedit natus autem repudiandae officia asperiores illo facilis officiis, iure modi molestias dolore in! Consequatur dolore blanditiis placeat expedita? Dolorem cum a nulla, sunt repudiandae quisquam hic tempora. Libero pariatur sint provident aperiam distinctio ex tenetur minus, ipsa ipsum dolor, deserunt officia nostrum rem sunt quisquam. Saepe nemo voluptates reiciendis doloribus odio necessitatibus, rem, quasi iusto deserunt nostrum soluta officiis</div><div><br></div><div>quae tenetur dicta optio? Quis tempore sapiente est? Nihil id nostrum iste quasi aspernatur delectus cupiditate dolor assumenda doloribus, ipsum reiciendis aut iusto necessitatibus eum nisi dolorum accusantium voluptate saepe officia. Dolores dicta, veniam, eius, omnis hic repellendus officia error dolorem aspernatur quaerat dolor labore illum nulla rerum facilis numquam ab tenetur maiores deserunt quidem reiciendis sapiente? Vel voluptas architecto omnis explicabo ipsum harum, dicta laborum, debitis sequi, ratione commodi! Quam ad laborum provident nulla? Pariatur accusantium cum provident eos assumenda, praesentium excepturi libero officiis. Fugit, odit nihil quasi alias non quo saepe cupiditate fuga consequuntur architecto ipsum, sint quod fugiat debitis hic accusantium accusamus dignissimos adipisci recusandae. Consequuntur sint minus praesentium&nbsp;</div><div><br></div><div>cumque sit facilis magni! Aperiam reiciendis nesciunt eius praesentium nemo asperiores sunt aspernatur placeat voluptates sapiente quos obcaecati earum voluptas repellat nobis porro impedit tempore, suscipit sed quisquam deserunt beatae. Autem dignissimos iure quisquam nesciunt aspernatur qui fugiat enim velit dicta aut cupiditate odio nulla, molestiae voluptatum impedit laboriosam aperiam placeat ratione totam doloribus sed! A, cum. Deserunt, error sunt cumque doloribus sit distinctio earum recusandae quam mollitia obcaecati nemo in ab, reiciendis nulla totam aliquam hic odio vero inventore porro repudiandae quod quasi. Omnis veniam blanditiis dolore sed eaque vel cumque ab?</div>', 13, NULL, '2024-03-09 18:15:35', '2024-03-09 18:15:35'),
(3, 3, 1, 'PHP', 'php', 'post-images/FwPpgRhuDd2rGEM27nbsGDvErywxFTmzTn3V9xXE.png', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem molestiae consequatur animi. Laborum ex qui esse perferendis repellat dolore, id sapiente! Et earum inventore minus veritatis, omnis...', '<div>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem molestiae consequatur animi. Laborum ex qui esse perferendis repellat dolore, id sapiente! Et earum inventore minus veritatis, omnis tempora nulla provident enim quisquam dignissimos eum nihil, impedit natus autem repudiandae officia asperiores illo facilis officiis, iure modi molestias dolore in! Consequatur dolore blanditiis placeat expedita? Dolorem cum a nulla, sunt repudiandae quisquam hic tempora. Libero pariatur sint provident aperiam distinctio ex tenetur minus, ipsa ipsum dolor, deserunt officia nostrum rem sunt quisquam. Saepe nemo voluptates reiciendis doloribus odio necessitatibus, rem, quasi iusto deserunt nostrum soluta officiis</div><div><br></div><div>quae tenetur dicta optio? Quis tempore sapiente est? Nihil id nostrum iste quasi aspernatur delectus cupiditate dolor assumenda doloribus, ipsum reiciendis aut iusto necessitatibus eum nisi dolorum accusantium voluptate saepe officia. Dolores dicta, veniam, eius, omnis hic repellendus officia error dolorem aspernatur quaerat dolor labore illum nulla rerum facilis numquam ab tenetur maiores deserunt quidem reiciendis sapiente? Vel voluptas architecto omnis explicabo ipsum harum, dicta laborum, debitis sequi, ratione commodi! Quam ad laborum provident nulla? Pariatur accusantium cum provident eos assumenda, praesentium excepturi libero officiis. Fugit, odit nihil quasi alias non quo saepe cupiditate fuga consequuntur architecto ipsum, sint quod fugiat debitis hic accusantium accusamus dignissimos adipisci recusandae. Consequuntur sint minus praesentium&nbsp;</div><div><br></div><div>cumque sit facilis magni! Aperiam reiciendis nesciunt eius praesentium nemo asperiores sunt aspernatur placeat voluptates sapiente quos obcaecati earum voluptas repellat nobis porro impedit tempore, suscipit sed quisquam deserunt beatae. Autem dignissimos iure quisquam nesciunt aspernatur qui fugiat enim velit dicta aut cupiditate odio nulla, molestiae voluptatum impedit laboriosam aperiam placeat ratione totam doloribus sed! A, cum. Deserunt, error sunt cumque doloribus sit distinctio earum recusandae quam mollitia obcaecati nemo in ab, reiciendis nulla totam aliquam hic odio vero inventore porro repudiandae quod quasi. Omnis veniam blanditiis dolore sed eaque vel cumque ab?</div>', 2, NULL, '2024-03-09 18:15:51', '2024-03-09 18:15:51'),
(4, 4, 1, 'Python', 'python', 'post-images/urxkH2CFVpZZIPGzSJ8Vw3wBTMTBEZ7x2w0KOmTS.png', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem molestiae consequatur animi. Laborum ex qui esse perferendis repellat dolore, id sapiente! Et earum inventore minus veritatis, omnis...', '<div>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem molestiae consequatur animi. Laborum ex qui esse perferendis repellat dolore, id sapiente! Et earum inventore minus veritatis, omnis tempora nulla provident enim quisquam dignissimos eum nihil, impedit natus autem repudiandae officia asperiores illo facilis officiis, iure modi molestias dolore in! Consequatur dolore blanditiis placeat expedita? Dolorem cum a nulla, sunt repudiandae quisquam hic tempora. Libero pariatur sint provident aperiam distinctio ex tenetur minus, ipsa ipsum dolor, deserunt officia nostrum rem sunt quisquam. Saepe nemo voluptates reiciendis doloribus odio necessitatibus, rem, quasi iusto deserunt nostrum soluta officiis</div><div><br></div><div>quae tenetur dicta optio? Quis tempore sapiente est? Nihil id nostrum iste quasi aspernatur delectus cupiditate dolor assumenda doloribus, ipsum reiciendis aut iusto necessitatibus eum nisi dolorum accusantium voluptate saepe officia. Dolores dicta, veniam, eius, omnis hic repellendus officia error dolorem aspernatur quaerat dolor labore illum nulla rerum facilis numquam ab tenetur maiores deserunt quidem reiciendis sapiente? Vel voluptas architecto omnis explicabo ipsum harum, dicta laborum, debitis sequi, ratione commodi! Quam ad laborum provident nulla? Pariatur accusantium cum provident eos assumenda, praesentium excepturi libero officiis. Fugit, odit nihil quasi alias non quo saepe cupiditate fuga consequuntur architecto ipsum, sint quod fugiat debitis hic accusantium accusamus dignissimos adipisci recusandae. Consequuntur sint minus praesentium&nbsp;</div><div><br></div><div>cumque sit facilis magni! Aperiam reiciendis nesciunt eius praesentium nemo asperiores sunt aspernatur placeat voluptates sapiente quos obcaecati earum voluptas repellat nobis porro impedit tempore, suscipit sed quisquam deserunt beatae. Autem dignissimos iure quisquam nesciunt aspernatur qui fugiat enim velit dicta aut cupiditate odio nulla, molestiae voluptatum impedit laboriosam aperiam placeat ratione totam doloribus sed! A, cum. Deserunt, error sunt cumque doloribus sit distinctio earum recusandae quam mollitia obcaecati nemo in ab, reiciendis nulla totam aliquam hic odio vero inventore porro repudiandae quod quasi. Omnis veniam blanditiis dolore sed eaque vel cumque ab?</div>', 5, NULL, '2024-03-09 18:16:17', '2024-03-09 18:16:17'),
(5, 1, 1, 'Kesana Kemari', 'kesana-kemari', 'post-images/YuAVoRMntqgR5KimUOEYWCRbXs1hgNHAJIgGds7F.png', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem molestiae consequatur animi. Laborum ex qui esse perferendis repellat dolore, id sapiente! Et earum inventore minus veritatis, omnis...', '<div>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem molestiae consequatur animi. Laborum ex qui esse perferendis repellat dolore, id sapiente! Et earum inventore minus veritatis, omnis tempora nulla provident enim quisquam dignissimos eum nihil, impedit natus autem repudiandae officia asperiores illo facilis officiis, iure modi molestias dolore in! Consequatur dolore blanditiis placeat expedita? Dolorem cum a nulla, sunt repudiandae quisquam hic tempora. Libero pariatur sint provident aperiam distinctio ex tenetur minus, ipsa ipsum dolor, deserunt officia nostrum rem sunt quisquam. Saepe nemo voluptates reiciendis doloribus odio necessitatibus, rem, quasi iusto deserunt nostrum soluta officiis</div><div><br></div><div>quae tenetur dicta optio? Quis tempore sapiente est? Nihil id nostrum iste quasi aspernatur delectus cupiditate dolor assumenda doloribus, ipsum reiciendis aut iusto necessitatibus eum nisi dolorum accusantium voluptate saepe officia. Dolores dicta, veniam, eius, omnis hic repellendus officia error dolorem aspernatur quaerat dolor labore illum nulla rerum facilis numquam ab tenetur maiores deserunt quidem reiciendis sapiente? Vel voluptas architecto omnis explicabo ipsum harum, dicta laborum, debitis sequi, ratione commodi! Quam ad laborum provident nulla? Pariatur accusantium cum provident eos assumenda, praesentium excepturi libero officiis. Fugit, odit nihil quasi alias non quo saepe cupiditate fuga consequuntur architecto ipsum, sint quod fugiat debitis hic accusantium accusamus dignissimos adipisci recusandae. Consequuntur sint minus praesentium&nbsp;</div><div><br></div><div>cumque sit facilis magni! Aperiam reiciendis nesciunt eius praesentium nemo asperiores sunt aspernatur placeat voluptates sapiente quos obcaecati earum voluptas repellat nobis porro impedit tempore, suscipit sed quisquam deserunt beatae. Autem dignissimos iure quisquam nesciunt aspernatur qui fugiat enim velit dicta aut cupiditate odio nulla, molestiae voluptatum impedit laboriosam aperiam placeat ratione totam doloribus sed! A, cum. Deserunt, error sunt cumque doloribus sit distinctio earum recusandae quam mollitia obcaecati nemo in ab, reiciendis nulla totam aliquam hic odio vero inventore porro repudiandae quod quasi. Omnis veniam blanditiis dolore sed eaque vel cumque ab?</div>', 111, NULL, '2024-03-09 18:16:48', '2024-03-09 18:16:48'),
(6, 1, 1, 'changes your mine', 'changes-your-mine', 'post-images/Th3FhGVz2Dxr12SweZS4fEhrpbri760b7EfNX8vy.png', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem molestiae consequatur animi. Laborum ex qui esse perferendis repellat dolore, id sapiente! Et earum inventore minus veritatis, omnis...', '<div>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem molestiae consequatur animi. Laborum ex qui esse perferendis repellat dolore, id sapiente! Et earum inventore minus veritatis, omnis tempora nulla provident enim quisquam dignissimos eum nihil, impedit natus autem repudiandae officia asperiores illo facilis officiis, iure modi molestias dolore in! Consequatur dolore blanditiis placeat expedita? Dolorem cum a nulla, sunt repudiandae quisquam hic tempora. Libero pariatur sint provident aperiam distinctio ex tenetur minus, ipsa ipsum dolor, deserunt officia nostrum rem sunt quisquam. Saepe nemo voluptates reiciendis doloribus odio necessitatibus, rem, quasi iusto deserunt nostrum soluta officiis</div><div><br></div><div>quae tenetur dicta optio? Quis tempore sapiente est? Nihil id nostrum iste quasi aspernatur delectus cupiditate dolor assumenda doloribus, ipsum reiciendis aut iusto necessitatibus eum nisi dolorum accusantium voluptate saepe officia. Dolores dicta, veniam, eius, omnis hic repellendus officia error dolorem aspernatur quaerat dolor labore illum nulla rerum facilis numquam ab tenetur maiores deserunt quidem reiciendis sapiente? Vel voluptas architecto omnis explicabo ipsum harum, dicta laborum, debitis sequi, ratione commodi! Quam ad laborum provident nulla? Pariatur accusantium cum provident eos assumenda, praesentium excepturi libero officiis. Fugit, odit nihil quasi alias non quo saepe cupiditate fuga consequuntur architecto ipsum, sint quod fugiat debitis hic accusantium accusamus dignissimos adipisci recusandae. Consequuntur sint minus praesentium&nbsp;</div><div><br></div><div>cumque sit facilis magni! Aperiam reiciendis nesciunt eius praesentium nemo asperiores sunt aspernatur placeat voluptates sapiente quos obcaecati earum voluptas repellat nobis porro impedit tempore, suscipit sed quisquam deserunt beatae. Autem dignissimos iure quisquam nesciunt aspernatur qui fugiat enim velit dicta aut cupiditate odio nulla, molestiae voluptatum impedit laboriosam aperiam placeat ratione totam doloribus sed! A, cum. Deserunt, error sunt cumque doloribus sit distinctio earum recusandae quam mollitia obcaecati nemo in ab, reiciendis nulla totam aliquam hic odio vero inventore porro repudiandae quod quasi. Omnis veniam blanditiis dolore sed eaque vel cumque ab?</div>', 0, NULL, '2024-03-09 18:17:19', '2024-03-09 20:16:40'),
(7, 3, 1, 'Hello World', 'hello-world', 'post-images/9l2A3M8OUmXbgVPCXCrb6FULuFAA0v2BJAku4f3y.png', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem molestiae consequatur animi. Laborum ex qui esse perferendis repellat dolore, id sapiente! Et earum inventore minus veritatis, omnis...', '<div>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem molestiae consequatur animi. Laborum ex qui esse perferendis repellat dolore, id sapiente! Et earum inventore minus veritatis, omnis tempora nulla provident enim quisquam dignissimos eum nihil, impedit natus autem repudiandae officia asperiores illo facilis officiis, iure modi molestias dolore in! Consequatur dolore blanditiis placeat expedita? Dolorem cum a nulla, sunt repudiandae quisquam hic tempora. Libero pariatur sint provident aperiam distinctio ex tenetur minus, ipsa ipsum dolor, deserunt officia nostrum rem sunt quisquam. Saepe nemo voluptates reiciendis doloribus odio necessitatibus, rem, quasi iusto deserunt nostrum soluta officiis</div><div><br></div><div>quae tenetur dicta optio? Quis tempore sapiente est? Nihil id nostrum iste quasi aspernatur delectus cupiditate dolor assumenda doloribus, ipsum reiciendis aut iusto necessitatibus eum nisi dolorum accusantium voluptate saepe officia. Dolores dicta, veniam, eius, omnis hic repellendus officia error dolorem aspernatur quaerat dolor labore illum nulla rerum facilis numquam ab tenetur maiores deserunt quidem reiciendis sapiente? Vel voluptas architecto omnis explicabo ipsum harum, dicta laborum, debitis sequi, ratione commodi! Quam ad laborum provident nulla? Pariatur accusantium cum provident eos assumenda, praesentium excepturi libero officiis. Fugit, odit nihil quasi alias non quo saepe cupiditate fuga consequuntur architecto ipsum, sint quod fugiat debitis hic accusantium accusamus dignissimos adipisci recusandae. Consequuntur sint minus praesentium&nbsp;</div><div><br></div><div>cumque sit facilis magni! Aperiam reiciendis nesciunt eius praesentium nemo asperiores sunt aspernatur placeat voluptates sapiente quos obcaecati earum voluptas repellat nobis porro impedit tempore, suscipit sed quisquam deserunt beatae. Autem dignissimos iure quisquam nesciunt aspernatur qui fugiat enim velit dicta aut cupiditate odio nulla, molestiae voluptatum impedit laboriosam aperiam placeat ratione totam doloribus sed! A, cum. Deserunt, error sunt cumque doloribus sit distinctio earum recusandae quam mollitia obcaecati nemo in ab, reiciendis nulla totam aliquam hic odio vero inventore porro repudiandae quod quasi. Omnis veniam blanditiis dolore sed eaque vel cumque ab?</div>', 1, NULL, '2024-03-09 18:17:44', '2024-03-09 18:17:44'),
(8, 2, 1, 'Masa Muda', 'masa-muda', 'post-images/FSTBXaMbpk01LZDj9S2kvGHMbHYjCLuM12VuomUf.png', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem molestiae consequatur animi. Laborum ex qui esse perferendis repellat dolore, id sapiente! Et earum inventore minus veritatis, omnis...', '<div>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem molestiae consequatur animi. Laborum ex qui esse perferendis repellat dolore, id sapiente! Et earum inventore minus veritatis, omnis tempora nulla provident enim quisquam dignissimos eum nihil, impedit natus autem repudiandae officia asperiores illo facilis officiis, iure modi molestias dolore in! Consequatur dolore blanditiis placeat expedita? Dolorem cum a nulla, sunt repudiandae quisquam hic tempora. Libero pariatur sint provident aperiam distinctio ex tenetur minus, ipsa ipsum dolor, deserunt officia nostrum rem sunt quisquam. Saepe nemo voluptates reiciendis doloribus odio necessitatibus, rem, quasi iusto deserunt nostrum soluta officiis</div><div><br></div><div>quae tenetur dicta optio? Quis tempore sapiente est? Nihil id nostrum iste quasi aspernatur delectus cupiditate dolor assumenda doloribus, ipsum reiciendis aut iusto necessitatibus eum nisi dolorum accusantium voluptate saepe officia. Dolores dicta, veniam, eius, omnis hic repellendus officia error dolorem aspernatur quaerat dolor labore illum nulla rerum facilis numquam ab tenetur maiores deserunt quidem reiciendis sapiente? Vel voluptas architecto omnis explicabo ipsum harum, dicta laborum, debitis sequi, ratione commodi! Quam ad laborum provident nulla? Pariatur accusantium cum provident eos assumenda, praesentium excepturi libero officiis. Fugit, odit nihil quasi alias non quo saepe cupiditate fuga consequuntur architecto ipsum, sint quod fugiat debitis hic accusantium accusamus dignissimos adipisci recusandae. Consequuntur sint minus praesentium&nbsp;</div><div><br></div><div>cumque sit facilis magni! Aperiam reiciendis nesciunt eius praesentium nemo asperiores sunt aspernatur placeat voluptates sapiente quos obcaecati earum voluptas repellat nobis porro impedit tempore, suscipit sed quisquam deserunt beatae. Autem dignissimos iure quisquam nesciunt aspernatur qui fugiat enim velit dicta aut cupiditate odio nulla, molestiae voluptatum impedit laboriosam aperiam placeat ratione totam doloribus sed! A, cum. Deserunt, error sunt cumque doloribus sit distinctio earum recusandae quam mollitia obcaecati nemo in ab, reiciendis nulla totam aliquam hic odio vero inventore porro repudiandae quod quasi. Omnis veniam blanditiis dolore sed eaque vel cumque ab?</div>', 111, NULL, '2024-03-09 18:19:08', '2024-03-09 18:19:08'),
(9, 1, 1, 'Kaya', 'kaya', 'post-images/Kzt7X5CY1FjIMxsjXQA1BN5fTrWRXD7nvJ3r4d0y.png', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem molestiae consequatur animi. Laborum ex qui esse perferendis repellat dolore, id sapiente! Et earum inventore minus veritatis, omnis...', '<div>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem molestiae consequatur animi. Laborum ex qui esse perferendis repellat dolore, id sapiente! Et earum inventore minus veritatis, omnis tempora nulla provident enim quisquam dignissimos eum nihil, impedit natus autem repudiandae officia asperiores illo facilis officiis, iure modi molestias dolore in! Consequatur dolore blanditiis placeat expedita? Dolorem cum a nulla, sunt repudiandae quisquam hic tempora. Libero pariatur sint provident aperiam distinctio ex tenetur minus, ipsa ipsum dolor, deserunt officia nostrum rem sunt quisquam. Saepe nemo voluptates reiciendis doloribus odio necessitatibus, rem, quasi iusto deserunt nostrum soluta officiis</div><div><br></div><div>quae tenetur dicta optio? Quis tempore sapiente est? Nihil id nostrum iste quasi aspernatur delectus cupiditate dolor assumenda doloribus, ipsum reiciendis aut iusto necessitatibus eum nisi dolorum accusantium voluptate saepe officia. Dolores dicta, veniam, eius, omnis hic repellendus officia error dolorem aspernatur quaerat dolor labore illum nulla rerum facilis numquam ab tenetur maiores deserunt quidem reiciendis sapiente? Vel voluptas architecto omnis explicabo ipsum harum, dicta laborum, debitis sequi, ratione commodi! Quam ad laborum provident nulla? Pariatur accusantium cum provident eos assumenda, praesentium excepturi libero officiis. Fugit, odit nihil quasi alias non quo saepe cupiditate fuga consequuntur architecto ipsum, sint quod fugiat debitis hic accusantium accusamus dignissimos adipisci recusandae. Consequuntur sint minus praesentium&nbsp;</div><div><br></div><div>cumque sit facilis magni! Aperiam reiciendis nesciunt eius praesentium nemo asperiores sunt aspernatur placeat voluptates sapiente quos obcaecati earum voluptas repellat nobis porro impedit tempore, suscipit sed quisquam deserunt beatae. Autem dignissimos iure quisquam nesciunt aspernatur qui fugiat enim velit dicta aut cupiditate odio nulla, molestiae voluptatum impedit laboriosam aperiam placeat ratione totam doloribus sed! A, cum. Deserunt, error sunt cumque doloribus sit distinctio earum recusandae quam mollitia obcaecati nemo in ab, reiciendis nulla totam aliquam hic odio vero inventore porro repudiandae quod quasi. Omnis veniam blanditiis dolore sed eaque vel cumque ab?</div>', 120, NULL, '2024-03-09 18:19:30', '2024-03-09 18:19:30'),
(10, 6, 4, 'The Ghost Hunter', 'the-ghost-hunter', 'post-images/eE87tl1DzDGuwxDPD8IfhkZdzOLgv4M66jox1hRf.png', 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Atque accusantium a laudantium ea alias perferendis. Quis repudiandae quo impedit accusantium, debitis id quasi doloribus accusamus maxime! Od...', '<div>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Atque accusantium a laudantium ea alias perferendis. Quis repudiandae quo impedit accusantium, debitis id quasi doloribus accusamus maxime! Odit esse libero, laudantium at, alias deleniti minima magnam laboriosam autem hic praesentium debitis provident, culpa dolores cupiditate architecto suscipit veritatis. Veniam ut placeat magnam dicta itaque, illum porro atque fugiat nemo dolore aut voluptatum excepturi, incidunt est ad. Officia repudiandae facere molestias dolore tempora quod consequatur ullam unde. Fugiat magni earum, doloremque asperiores minus facere eligendi repudiandae in autem aperiam. Ex officia nihil nesciunt sunt. Tempore, aperiam! Dolorem ut&nbsp;</div><div><br></div><div>aspernatur nulla, voluptatum vel ea adipisci provident deserunt velit officiis harum possimus quisquam dicta atque sapiente repellat nemo molestiae, quas, ad reprehenderit itaque. Temporibus suscipit tempora dolores sint pariatur aspernatur distinctio quae maxime vitae? Velit in atque mollitia, cum suscipit temporibus laudantium pariatur facilis rerum dignissimos earum a odio deleniti quaerat voluptatibus alias praesentium officiis itaque voluptate. Inventore tempora sint dignissimos labore consequuntur? Dolorum asperiores debitis illo quibusdam sapiente deleniti quasi praesentium veniam et sunt id suscipit, pariatur, ea perferendis, facere ducimus unde! Eaque dolore quibusdam modi quas! Necessitatibus id quidem nobis inventore! Nemo, temporibus repellat! Non iure, quam, exercitationem, tempora sequi ratione eos quidem eveniet amet reprehenderit enim nesciunt&nbsp;</div><div><br></div><div>ab dignissimos! Non perferendis molestiae incidunt ab, aut impedit. Necessitatibus, perferendis explicabo? Delectus, minima? Iure voluptatum repudiandae dolor. Aspernatur perspiciatis ex et non, quam porro nesciunt quae cum, fuga dolorem, repellendus beatae tempore ut consequatur nostrum incidunt blanditiis? Ab, omnis? Rem harum repellat quidem iusto repudiandae impedit officiis blanditiis aspernatur nesciunt aliquam, iste eaque soluta quis tempore sed delectus laborum minus sunt. Repudiandae fuga similique quis. Doloremque obcaecati ratione rerum culpa molestias temporibus nostrum eaque illum consequuntur, rem, beatae autem libero quia sunt, reprehenderit sint sapiente nam? Amet iste voluptatum libero perferendis nulla voluptatem?</div>', 128, NULL, '2024-03-09 20:10:25', '2024-03-09 20:16:37');

-- --------------------------------------------------------

--
-- Table structure for table `ulasans`
--

CREATE TABLE `ulasans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `ulasan` text NOT NULL,
  `rating` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ulasans`
--

INSERT INTO `ulasans` (`id`, `user_id`, `post_id`, `ulasan`, `rating`, `created_at`, `updated_at`) VALUES
(1, 2, 10, 'kerenn abiiezzz', 5, '2024-03-09 20:14:19', '2024-03-09 20:14:19'),
(2, 3, 10, 'iya wehh keren banget', 5, '2024-03-09 20:15:08', '2024-03-09 20:15:08'),
(3, 2, 10, 'gilaa ini buku', 5, '2024-03-10 19:21:16', '2024-03-10 19:21:16');

-- --------------------------------------------------------

--
-- Table structure for table `ulasan_aplikasis`
--

CREATE TABLE `ulasan_aplikasis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `ulasanAplikasi` text NOT NULL,
  `ratingAplikasi` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `privilage` enum('admin','petugas','peminjam') NOT NULL DEFAULT 'peminjam',
  `tentang` text NOT NULL DEFAULT '-',
  `alamat` text NOT NULL DEFAULT '-',
  `jenisKelamin` enum('-','Laki-laki','Perempuan') NOT NULL DEFAULT '-',
  `status` enum('-','Lajang','Berpacaran','Sudah Menikah') NOT NULL DEFAULT '-',
  `akunMedsos` text NOT NULL DEFAULT '-',
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `privilage`, `tentang`, `alamat`, `jenisKelamin`, `status`, `akunMedsos`, `foto`) VALUES
(1, 'admin', 'admin', 'admin@gmail.com', NULL, '$2y$12$EL9cH3LnSa5KPiaCOEEmqeK5M7LfETh5hTI9eMmSB69CQiTeAqxAe', NULL, '2024-03-09 18:06:53', '2024-03-09 18:06:53', 'admin', '-', '-', '-', '-', '-', NULL),
(2, 'Muhammad Ryan Handhika Susanto', 'Ryan Handhika', 'ryanhandika712@gmail.com', NULL, '$2y$12$I96wTd4ywpR8G1towHSDLe4AdP6SiKawB6vxMnnX.UiVhOV7LkoC6', NULL, '2024-03-09 18:07:43', '2024-03-09 18:07:43', 'peminjam', '-', '-', '-', '-', '-', NULL),
(3, 'Reva Fidela Pandjoro', 'reva fidela', 'adel@gmail.com', NULL, '$2y$12$N/BVQez7jc1LbVMbI4F5y.E9ZJZIH7aVl/X.Q71MYLkOfldBZ81q6', NULL, '2024-03-09 18:09:06', '2024-03-09 18:09:06', 'peminjam', '-', '-', '-', '-', '-', NULL),
(4, 'petugas1', 'petugas1', 'petugas1@gmail.com', NULL, '$2y$12$tLu85NduIUImJThztEMTuOXxULmKOcMQQTjjjFnez2gOFFVY5QDzC', NULL, '2024-03-09 18:18:03', '2024-03-09 18:18:03', 'petugas', '-', '-', '-', '-', '-', NULL),
(5, 'petugas2', 'petugas2', 'petugas2@gmail.com', NULL, '$2y$12$5zJhydK3UUAxYDTwVLG8dOLPg/oVsR/lQAfWaW16FIJ5xPT2Iib4y', NULL, '2024-03-09 18:18:31', '2024-03-09 18:18:31', 'petugas', '-', '-', '-', '-', '-', NULL);

-- --------------------------------------------------------

--
-- Structure for view `datasementara`
--
DROP TABLE IF EXISTS `datasementara`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `datasementara`  AS SELECT `peminjams`.`user_id` AS `user_id`, `peminjams`.`post_id` AS `post_id`, `peminjams`.`tanggal_peminjam` AS `tanggal_peminjam`, `peminjams`.`tanggal_pengembalian` AS `tanggal_pengembalian`, `peminjams`.`status_peminjaman` AS `status_peminjaman` FROM `peminjams``peminjams`  ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `koleksi_pribadis`
--
ALTER TABLE `koleksi_pribadis`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `peminjams`
--
ALTER TABLE `peminjams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `posts_slug_unique` (`slug`);

--
-- Indexes for table `ulasans`
--
ALTER TABLE `ulasans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ulasan_aplikasis`
--
ALTER TABLE `ulasan_aplikasis`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `koleksi_pribadis`
--
ALTER TABLE `koleksi_pribadis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `peminjams`
--
ALTER TABLE `peminjams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `ulasans`
--
ALTER TABLE `ulasans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ulasan_aplikasis`
--
ALTER TABLE `ulasan_aplikasis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

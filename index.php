<?php

$posts = [
   [
           'user' => [
                   'username' => 'admin',
                   'avatar' => 'https://picsum.photos/200/300',
           ],
       'image' => 'https://i.pinimg.com/736x/91/99/0a/91990a249038949a1cf5357f0a3a8162.jpg',
       'caption' => 'ahoj',
       'likes' => rand(20,1000)
   ],
    [
            'user' => [
                    'username' => 'user',
                'avatar' => 'https://picsum.photos/200/300',
    ],
        'image' => 'https://i.pinimg.com/736x/ce/98/6d/ce986dea765c2449287cf32e0a841a70.jpg',
        'caption' => 'cau',
        'likes' => rand(20,1000),
        ],
    [
            'user' => [
                    'username' => 'random',
                'avatar' => 'https://picsum.photos/200/300',
    ],
        'image' => 'https://i.pinimg.com/1200x/fe/8b/21/fe8b210c03f347f759c6b6bc7fcece7e.jpg',
        'caption' => 'cauahoj',
        'likes' => rand(20,1000),
        ],
    ];
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Instagram</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <div class="logo">Instagram</div>
    <ul>
        <li><span class="icon"></span>Home</li>
        <li><span class="icon"></span>Search</li>
        <li><span class="icon"></span>Explore</li>
        <li><span class="icon"></span>Reels</li>
        <li><span class="icon"></span>Messages</li>
        <li><span class="icon"></span>Notifications</li>
        <li><span class="icon"></span>Create</li>
        <li><span class="icon"></span>Profile</li>
        <li class="low"><span class="icon">More</span></li>
        <li class="low"><span class="icon">Also from Meta</span></li>
    </ul>

</div>

<div class="feed">
    <?php foreach ($posts as $post): ?>
        <div class="post">
            <div class="post-header">
                <img class="avatar" src="<?php echo $post['user']['avatar']; ?>">
                <strong><?php echo $post['user']['username']; ?></strong>
            </div>
            <img class="main" src="<?php echo $post['image']; ?>" alt="post image">
            <div class="post-content">
                <div class="likes"><?php echo $post['likes']; ?>likes </div>
                <div class="caption"><strong><?php echo $post['user']['username']?></strong> <?php echo $post['caption']; ?></div>
                <div class="comments">View all comments</div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
</body>

</html>


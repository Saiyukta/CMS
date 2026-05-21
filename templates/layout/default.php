<?php
/**
 * @var App\View\AppView $this
 */
$currentUser = $this->request
    ->getAttribute('identity')
    ?->getOriginalData();

$cakeDescription = 'CakePHP CMS';
?>

<!DOCTYPE html>
<html>

<head>

    <?php echo $this->Html->charset(); ?>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?php echo $cakeDescription; ?>:
        <?php echo $this->fetch('title'); ?>
    </title>

    <?php echo $this->Html->meta('icon'); ?>

    <?php echo $this->Html->css([
        'normalize.min',
        'milligram.min',
        'fonts',
        'cake',
    ]); ?>

    <?php echo $this->fetch('meta'); ?>
    <?php echo $this->fetch('css'); ?>
    <?php echo $this->fetch('script'); ?>

    <style>

        body {
            background: #f5f7fa;
            margin: 0;
            padding: 0;
        }

        .top-nav {
             width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            background: #1f2937;
            color: white;
            
            display: flex;
            justify-content: space-between;
            align-items: center;

            padding: 1rem 2rem;

            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .top-nav-title {
            padding-left: 8rem;
        }

        .top-nav-title a {
            color: white;
            text-decoration: none;
            font-size: 2rem;
            font-weight: bold;
        }

        .top-nav-title span {
            color: #4ade80;
        }

        .top-nav-links {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding-right: 8rem;
        }

        .top-nav-links a {
            color: white;
            text-decoration: none;

            padding: 0.5rem 1rem;

            border-radius: 6px;

            transition: 0.3s ease;
        }

        .top-nav-links a:hover {
            background: #374151;
            color: #4ade80;
        }

        .user-badge {
            background: #374151;

            padding: 0.5rem 1rem;

            border-radius: 20px;

            font-size: 0.9rem;
        }

        .main {
            padding-top: 2rem;
        }

        .container {
            background: white;

            padding: 2rem;

            border-radius: 12px;

            box-shadow: 0 2px 12px rgba(0,0,0,0.05);

            margin-top: 2rem;
        }

    </style>

</head>

<body >

    <nav class="top-nav">

        <div class="top-nav-title">

            <a href="<?php echo $this->Url->build('/'); ?>">
                <span>C</span>MS
            </a>

        </div>

        <div class="top-nav-links">

            <?php echo $this->Html->link(
                'Articles',
                ['controller' => 'Articles', 'action' => 'index']
            ); ?>

            <?php if ($currentUser) { ?>

               <?php echo $this->Html->link(
                   $currentUser?->role ?? 'User',
                   ['controller' => 'Users', 'action' => 'profile']
               ); ?>

               
                <?php if ($currentUser->role === 'Admin') { ?>

                    <?php echo $this->Html->link(
                        'Users',
                        ['controller' => 'Users', 'action' => 'index']
                    ); ?>

                <?php } ?>


                <?php echo $this->Form->postLink(
                    'Logout',
                    ['controller' => 'Users', 'action' => 'logout'],
                    [
                        'confirm' => 'Are you sure you want to logout?',
                    ]
                ); ?>

            <?php } else { ?>

                <?php echo $this->Html->link(
                    'Login',
                    ['controller' => 'Users', 'action' => 'login']
                ); ?>

            <?php } ?>

        </div>

    </nav>

    <main class="main">

        <div class="container">

            <?php echo $this->Flash->render(); ?>

            <?php echo $this->fetch('content'); ?>

        </div>

    </main>

</body>

</html>
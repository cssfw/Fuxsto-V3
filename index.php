<!doctype html>
<html lang="zh-cn">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <meta name="renderer" content="webkit">

    <!-- MDUI CSS -->
    <link rel="stylesheet" href="/mdui/css/mdui.min.css">
    <link rel="stylesheet" href="/Ruaka/Ruaka.ui.css">
    <link rel="stylesheet" href="/Ruaka/tip.css">
    <script src="/Ruaka/jump.js"></script>
    <script src="/Ruaka/res.js"></script>
    <script src="/Ruaka/tip.js"></script>

    <title>Fuxsto Host V3</title>

    <style>
      /* 自定义样式 */
      body {
        background-color: #f5f5f5;
      }
      .header {
        text-align: center;
        margin-top: 40px;
      }
      .buttons {
        text-align: center;
        margin-top: 20px;
      }
      .content {
        padding: 20px;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        margin-top: 30px;
      }
      .chip-container {
        text-align: center;
        margin-top: 20px;
      }
    </style>
  </head>
  <body class="rk-jump-in">

    <div class="mdui-container header">
      <div class="mdui-typo-display-4 mdui-text-color-blue-a200">Fuxsto</div>
      <div class="mdui-typo-display-3-opacity">Host</div>

      <div class="chip-container">
        <div class="mdui-chip">
          <span class="mdui-chip-icon mdui-color-blue">
            <i class="mdui-icon material-icons">donut_large</i>
          </span>
          <span class="mdui-chip-title">Make More Fun.</span>
        </div>
      </div>
      
      <div class="buttons">
        <?php 
        session_start();
        if ($_SESSION['log'] != 1) {
          echo '
          <a href="/user/register.fx" class="mdui-hoverable mdui-text-color-blue-a200 mdui-btn mdui-color-theme-accent mdui-ripple mdui-m-x-1">
            <i class="mdui-icon mdui-icon-left material-icons">assistant_photo</i> 注册
          </a>
          <a href="/user/sign.fx" class="mdui-hoverable mdui-text-color-blue-a200 mdui-btn mdui-color-theme-accent mdui-ripple mdui-m-x-1">
            <i class="mdui-icon mdui-icon-left material-icons">assistant_photo</i> 登陆
          </a>';
        } else {
          echo '<a href="/user" class="mdui-hoverable mdui-text-color-blue-a200 mdui-btn mdui-color-theme-accent mdui-ripple mdui-m-x-1">
            <i class="mdui-icon mdui-icon-left material-icons">assistant_photo</i> 用户中心
          </a>';
        }
        ?>
      </div>

      <div class="content">
        <div class="mdui-typo">
          <h1 class="mdui-text-color-blue-a200">关于我们</h1>
          <p>提供稳定,快速高效的服务,我们的团队致力于助力小站长,为您提供免费的空间托管/资源托管服务。</p>
          <p>团队至今已成立两年,紧跟时代的潮流,为你提供多样化现代化的业务。</p>
          <h1 class="mdui-text-color-blue-a200">展望未来</h1>
          <p>我们将持续为您提供优质的服务,我们将坚持以公益为宗旨。</p>
        </div>
      </div>
    </div>

    <!-- MDUI JavaScript -->
    <script src="/mdui/js/mdui.min.js"></script>

  </body>
</html>

<?php 
include './head.php';
?>

  
  <div class="mdui-dialog mdui-card " id="pay">
     
<div class="mdui-card-media">
    <img src="https://api.fuxsto.cn/img.php"/>
    <div class="mdui-card-media-covered mdui-card-media-covered-gradient">
      <div class="mdui-card-primary">
        <div class="mdui-card-primary-title">捐赠</div>
        <div class="mdui-card-primary-subtitle">1元=10Star=1500积分</div>
      </div>
    </div>
  </div>
  
   <form normal action='https://cdn.fuxsto.cn/epayapi.php' class="mdui-card-content" method='POST' target="_blank">

  <!-- 金额 -->
  <div class="rk-in-gray-bg mdui-textfield mdui-textfield-floating-label">
    <div class="rk-in-la">
      <label class="mdui-textfield-label">金额</label>
    </div>
    <input type="float" class="rk-in-la mdui-textfield-input" name="WIDtotal_fee"/>
  </div>
<br>
  <!-- 订单号 -->
    
   <input name="WIDsubject" value="<?php echo 'Fuxsto Host 充值'; ?>" style="position: absolute; width: 0; height: 0; opacity: 0; pointer-events: none;" 
           readonly/>
  
   <input name="WIDout_trade_no" value="<?php echo date('YmdHis').mt_rand(100,999); ?>" style="position: absolute; width: 0; height: 0; opacity: 0; pointer-events: none;" 
           readonly/>
  
   <input name="user" value="<?php echo $user; ?>" style="position: absolute; width: 0; height: 0; opacity: 0; pointer-events: none;" 
           readonly/>
  
   
   <input name="pass" value="<?php echo $pass; ?>" style="position: absolute; width: 0; height: 0; opacity: 0; pointer-events: none;" 
           readonly/>
  
  <!-- 捐赠方式 -->
  
<select name="type" class="mdui-select" mdui-select="{position: 'top'}">
                  <option value="alipay">支付宝</option>   <option value="wxpay">微信(无法回调,正在修复,非必要请勿使用)</option>
         
</select>

  <br>
  <br>
  <!-- 提交按钮 -->
  <button type="submit" class="mdui-btn-block mdui-hoverable mdui-text-color-blue-a200 mdui-btn mdui-color-theme-accent mdui-ripple">
    提交
  </button>

</form>
</div>

 
    
 <div class="mdui-card">
  <div class="mdui-card-media">
    <img src="https://api.fuxsto.cn/img.php"/>
    <div class="mdui-card-media-covered mdui-card-media-covered-gradient">
      <div class="mdui-card-primary">
        <div class="mdui-card-primary-title">捐赠</div>
        <div class="mdui-card-primary-subtitle">捐赠获取更多积分</div>
      </div>
    </div>
  </div>
  <div class="mdui-card-content">
 
<a mdui-dialog="{target: '#pay',history: false}" class="mdui-btn-block mdui-hoverable mdui-text-color-blue-a200 mdui-btn mdui-color-theme-accent mdui-ripple">
    <i class="mdui-icon mdui-icon-left material-icons">assistant_photo</i> 立即捐赠
    </a>
    </div>
  </div>

    
    
    
  <div class="mdui-dialog" id="cap">
    
   <form action="./bi_get.fx" method="POST">
    <div class="mdui-card">
  <div class="mdui-card-media">
    <img src="./cap.fx"/>
    <div class="mdui-card-media-covered mdui-card-media-covered-gradient">
    </div>
  </div>
  <div class="mdui-card-content">
  <div class="rk-in-gray-bg mdui-textfield mdui-textfield-floating-label">
  <div class="rk-in-la">
  <label style="" class="mdui-textfield-label">请输入验证码</label>
  </div>
  <input class="rk-in-la mdui-textfield-input" name="cap" type="txt" />
</div>
<br>
<div id="rk-form-load" class="rk-a-hidden mdui-spinner mdui-spinner-colorful"></div>
<button style="margin-bottom: 15px;" class="mdui-float-right mdui-hoverable mdui-text-color-blue-a200 mdui-btn mdui-color-theme-accent mdui-ripple" type="submit"><div class="mdui-ripple-wave mdui-ripple-wave-fill" style="width: 121.166px; height: 121.166px; margin-top: -60.5828px; margin-left: -60.5828px; left: 47.0689px; top: 17.3311px; transform: translate3d(10.7781px, 0.668884px, 0px) scale(1.01);"></div>
    <i class="mdui-icon mdui-icon-left material-icons">assistant_photo</i> 立即验证
    </button>
    
    </div>
    
  </div>
  
   </form>
  </div></div>
  
  

  
    
    
    



       
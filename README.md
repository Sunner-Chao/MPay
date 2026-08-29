# MPay

基于 ThinkPHP/Webman 生态的个人收款中转平台，包含订单、账号/收款码管理、聚合码插件和监听相关代码。它不是支付宝或微信官方收单接口。

## 安装

    composer install

按 `composer.json`、`config/` 和 `public/` 配置数据库、缓存与 Web Server，再启动 Webman。具体入口和部署规则以当前分支为准。

## 账务安全

回调/监听事件必须验签并核对金额、订单号和商户，在事务内幂等更新订单。不要提交商户密钥、二维码、Cookie、聊天记录或生产数据库。使用个人收款码前确认平台规则、税务和业务授权。

## 许可证

以根目录 LICENSE/NOTICE、ThinkPHP/Webman 和支付 SDK 许可证共同约束使用。


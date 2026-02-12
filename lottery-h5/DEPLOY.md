# 旺财彩票 H5 部署指南

## 📦 目录结构

```
lottery-h5/
├── src/
│   ├── pages/          # 页面
│   │   ├── login/     # 登录
│   │   ├── home/      # 首页
│   │   ├── lottery/   # 购彩、投注
│   │   ├── order/     # 订单
│   │   └── profile/   # 我的
│   ├── components/     # 组件
│   ├── api/           # API接口
│   ├── utils/         # 工具
│   ├── App.vue        # 入口
│   └── main.js
├── manifest.json       # 配置
└── package.json       # 依赖
```

## 🚀 部署步骤

### 1. 安装 Node.js
确保服务器安装了 Node.js (v16+)
```bash
node -v
```

### 2. 上传并安装依赖
```bash
# 上传 lottery-h5 文件夹到服务器
# 进入目录
cd lottery-h5

# 安装依赖
npm install
```

### 3. 修改配置

**修改 `src/utils/request.js` 中的 API 地址：**
```javascript
const BASE_URL = 'http://你的后端域名/api.php'
```

**修改 `manifest.json` 中的应用名称：**
```json
{
  "name": "你的应用名称",
  "appid": "你的uni-app-appid"
}
```

### 4. 构建 H5
```bash
npm run build
```

构建完成后，`dist/build/h5/` 目录就是部署文件

### 5. 部署到 Web 服务器

**Nginx 示例配置：**
```nginx
server {
    listen 80;
    server_name 你的域名;
    root /var/www/lottery-h5;
    index index.html;
    
    location / {
        try_files $uri $uri/ /index.html;
    }
}
```

**Apache 示例：**
```apache
<VirtualHost *:80>
    DocumentRoot "/var/www/lottery-h5"
    <Directory "/var/www/lottery-h5">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

## 🔧 后端 API 对接

确保后端 API 文档 (`lottery-app/API_DOC.md`) 中的接口已实现：
- `/api/health` - 健康检查
- `/api/register` - 注册
- `/api/login` - 登录
- `/api/lottery/list` - 彩种列表
- `/api/order/create` - 下单
- `/api/order/list` - 订单列表
- `/api/user/info` - 用户信息
- `/api/user/balance` - 余额

## 📱 访问地址

部署完成后访问：`http://你的域名或IP`

## ⚠️ 注意事项

1. H5 模式使用 hash 路由，无需后端配置
2. 确保后端 API 已开启 CORS
3. 生产环境建议开启 HTTPS
4. 手机访问建议配置 viewport meta

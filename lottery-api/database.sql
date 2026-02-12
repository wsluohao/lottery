-- =============================================================================
-- 旺财彩票数据库初始化脚本
-- 数据库名: lottery
-- 字符集: utf8mb4
-- 排序规则: utf8mb4_unicode_ci
-- =============================================================================

-- -----------------------------------------------------------------------------
-- 1. 创建数据库（如果不存在）
-- -----------------------------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `lottery` 
    DEFAULT CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci;

USE `lottery`;

-- -----------------------------------------------------------------------------
-- 2. 用户表
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `lottery_user`;
CREATE TABLE `lottery_user` (
    `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT '用户ID',
    `mobile` varchar(20) NOT NULL COMMENT '手机号',
    `password` varchar(255) NOT NULL COMMENT '密码(加密存储)',
    `nickname` varchar(50) DEFAULT NULL COMMENT '昵称',
    `avatar` varchar(255) DEFAULT NULL COMMENT '头像URL',
    `balance` decimal(12,2) DEFAULT '0.00' COMMENT '余额(元)',
    `gold` decimal(12,4) DEFAULT '0.0000' COMMENT '金币(元)',
    `total_deposit` decimal(12,2) DEFAULT '0.00' COMMENT '累计充值',
    `total_withdraw` decimal(12,2) DEFAULT '0.00' COMMENT '累计提现',
    `total_win` decimal(12,2) DEFAULT '0.00' COMMENT '累计中奖',
    `status` tinyint(1) DEFAULT '1' COMMENT '状态:0禁用,1正常,2冻结',
    `vip_level` tinyint(1) DEFAULT '0' COMMENT 'VIP等级:0普通,1铜牌,2银牌,3金牌,4钻石',
    `invite_code` varchar(20) DEFAULT NULL COMMENT '邀请码',
    `inviter_id` int(10) unsigned DEFAULT NULL COMMENT '邀请人ID',
    `last_login_time` datetime DEFAULT NULL COMMENT '最后登录时间',
    `last_login_ip` varchar(50) DEFAULT NULL COMMENT '最后登录IP',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_mobile` (`mobile`),
    KEY `idx_inviter` (`inviter_id`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='用户表';

-- -----------------------------------------------------------------------------
-- 3. 用户金币记录表
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `lottery_user_gold_log`;
CREATE TABLE `lottery_user_gold_log` (
    `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `user_id` int(10) unsigned NOT NULL COMMENT '用户ID',
    `type` tinyint(1) NOT NULL COMMENT '类型:1签到,2分享,3邀请,4广告,5兑换,6投注,7活动,8其他',
    `gold` decimal(12,0) NOT NULL COMMENT '变动金币(正为增加,负为减少)',
    `balance` decimal(12,0) NOT NULL COMMENT '变动后金币余额',
    `remark` varchar(255) DEFAULT NULL COMMENT '备注',
    `order_no` varchar(50) DEFAULT NULL COMMENT '关联订单号',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    PRIMARY KEY (`id`),
    KEY `idx_user` (`user_id`),
    KEY `idx_type` (`type`),
    KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='用户金币记录表';

-- -----------------------------------------------------------------------------
-- 4. 用户任务表
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `lottery_user_task`;
CREATE TABLE `lottery_user_task` (
    `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `user_id` int(10) unsigned NOT NULL COMMENT '用户ID',
    `task_type` tinyint(1) NOT NULL COMMENT '任务类型:1签到,2分享,3邀请,4广告,5充值,6投注',
    `task_date` date NOT NULL COMMENT '任务日期',
    `status` tinyint(1) DEFAULT '0' COMMENT '状态:0未完成,1已完成',
    `count` int(10) unsigned DEFAULT '0' COMMENT '完成次数',
    `gold` decimal(12,0) DEFAULT '0' COMMENT '获得金币',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_user_task_date` (`user_id`,`task_type`,`task_date`),
    KEY `idx_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='用户每日任务表';

-- -----------------------------------------------------------------------------
-- 5. 彩种表
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `lottery_lottery`;
CREATE TABLE `lottery_lottery` (
    `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `name` varchar(50) NOT NULL COMMENT '彩种名称',
    `code` varchar(30) NOT NULL COMMENT '彩种代码',
    `icon` varchar(100) DEFAULT NULL COMMENT '图标URL',
    `category` varchar(20) NOT NULL COMMENT '分类:时时彩,快三,11选5,PK10,低频彩,竞彩足球,竞彩篮球',
    `play_type` varchar(50) DEFAULT NULL COMMENT '玩法类型(JSON)',
    `status` tinyint(1) DEFAULT '1' COMMENT '状态:0停售,1在售',
    `sort` int(10) unsigned DEFAULT '0' COMMENT '排序(越大越靠前)',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_code` (`code`),
    KEY `idx_category` (`category`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='彩种表';

-- -----------------------------------------------------------------------------
-- 6. 彩种玩法表
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `lottery_play_method`;
CREATE TABLE `lottery_play_method` (
    `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `lottery_code` varchar(30) NOT NULL COMMENT '彩种代码',
    `name` varchar(50) NOT NULL COMMENT '玩法名称',
    `code` varchar(30) NOT NULL COMMENT '玩法代码',
    `bet_example` varchar(255) DEFAULT NULL COMMENT '投注示例',
    `odds` decimal(10,4) NOT NULL DEFAULT '1.00' COMMENT '赔率',
    `min_bet` decimal(10,2) NOT NULL DEFAULT '2.00' COMMENT '最低投注',
    `max_bet` decimal(12,2) NOT NULL DEFAULT '50000.00' COMMENT '最高投注',
    `max_win` decimal(12,2) NOT NULL DEFAULT '500000.00' COMMENT '最高奖金',
    `sort` int(10) unsigned DEFAULT '0' COMMENT '排序',
    `status` tinyint(1) DEFAULT '1' COMMENT '状态:0停售,1在售',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_lottery_code` (`lottery_code`,`code`),
    KEY `idx_lottery` (`lottery_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='彩种玩法表';

-- -----------------------------------------------------------------------------
-- 7. 期号表
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `lottery_period`;
CREATE TABLE `lottery_period` (
    `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `lottery_code` varchar(30) NOT NULL COMMENT '彩种代码',
    `period` varchar(20) NOT NULL COMMENT '期号',
    `open_code` varchar(100) DEFAULT NULL COMMENT '开奖号码(逗号分隔)',
    `open_time` datetime DEFAULT NULL COMMENT '开奖时间',
    `bet_end_time` datetime DEFAULT NULL COMMENT '投注截止时间',
    `status` tinyint(1) DEFAULT '0' COMMENT '状态:0待开奖,1已开奖,2已追号',
    `remark` varchar(255) DEFAULT NULL COMMENT '备注',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_lottery_period` (`lottery_code`,`period`),
    KEY `idx_lottery` (`lottery_code`),
    KEY `idx_status` (`status`),
    KEY `idx_open_time` (`open_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='期号表';

-- -----------------------------------------------------------------------------
-- 8. 传统彩订单表
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `lottery_order`;
CREATE TABLE `lottery_order` (
    `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `order_no` varchar(50) NOT NULL COMMENT '订单号',
    `user_id` int(10) unsigned NOT NULL COMMENT '用户ID',
    `lottery_code` varchar(30) NOT NULL COMMENT '彩种代码',
    `lottery_name` varchar(50) NOT NULL COMMENT '彩种名称',
    `period` varchar(20) NOT NULL COMMENT '期号',
    `play_code` varchar(30) NOT NULL COMMENT '玩法代码',
    `play_name` varchar(50) NOT NULL COMMENT '玩法名称',
    `bet_content` text NOT NULL COMMENT '投注内容(JSON)',
    `multiple` int(10) unsigned DEFAULT '1' COMMENT '倍数',
    `count` int(10) unsigned NOT NULL COMMENT '注数',
    `unit_price` decimal(10,2) NOT NULL DEFAULT '2.00' COMMENT '单价',
    `total_amount` decimal(12,2) NOT NULL COMMENT '总金额',
    `use_gold` tinyint(1) DEFAULT '0' COMMENT '是否使用金币:0否,1是',
    `gold_amount` decimal(12,4) DEFAULT '0.0000' COMMENT '金币抵扣(元)',
    `real_amount` decimal(12,2) DEFAULT '0.00' COMMENT '实际支付',
    `odds` decimal(10,4) DEFAULT '1.00' COMMENT '赔率',
    `win_amount` decimal(12,2) DEFAULT '0.00' COMMENT '中奖金额',
    `status` tinyint(1) DEFAULT '0' COMMENT '状态:0待开奖,1已中奖,2未中奖,3已撤单,4已退款',
    `open_code` varchar(100) DEFAULT NULL COMMENT '开奖号码',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_order_no` (`order_no`),
    KEY `idx_user` (`user_id`),
    KEY `idx_lottery` (`lottery_code`),
    KEY `idx_status` (`status`),
    KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='传统彩订单表';

-- -----------------------------------------------------------------------------
-- 9. 竞彩赛事表
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `lottery_match`;
CREATE TABLE `lottery_match` (
    `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `match_id` varchar(50) NOT NULL COMMENT '第三方赛事ID',
    `sport_type` tinyint(1) NOT NULL DEFAULT '1' COMMENT '运动类型:1足球,2篮球',
    `league_name` varchar(100) NOT NULL COMMENT '联赛名称',
    `home_team` varchar(100) NOT NULL COMMENT '主队',
    `away_team` varchar(100) NOT NULL COMMENT '客队',
    `home_score` varchar(10) DEFAULT NULL COMMENT '主队比分',
    `away_score` varchar(10) DEFAULT NULL COMMENT '客队比分',
    `home_half_score` varchar(10) DEFAULT NULL COMMENT '主队半场比分',
    `away_half_score` varchar(10) DEFAULT NULL COMMENT '客队半场比分',
    `match_time` datetime NOT NULL COMMENT '比赛时间',
    `status` tinyint(1) DEFAULT '0' COMMENT '状态:0未开赛,1比赛中,2已结束,3已取消',
    `half_status` tinyint(1) DEFAULT '0' COMMENT '半场状态:0未完,1已结束',
    `source` varchar(50) DEFAULT NULL COMMENT '数据来源',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_match_id` (`match_id`),
    KEY `idx_sport` (`sport_type`),
    KEY `idx_match_time` (`match_time`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='竞彩赛事表';

-- -----------------------------------------------------------------------------
-- 10. 竞彩投注项表
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `lottery_match_bet`;
CREATE TABLE `lottery_match_bet` (
    `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `match_id` varchar(50) NOT NULL COMMENT '赛事ID',
    `bet_type` varchar(30) NOT NULL COMMENT '投注类型:胜平负,让球胜平负,大小球,让球大小球,比分,半全场等',
    `bet_option` varchar(50) NOT NULL COMMENT '投注选项:主胜/客胜/平,大球/小球等',
    `handicap` varchar(20) DEFAULT NULL COMMENT '让球数',
    `odds` decimal(10,4) NOT NULL COMMENT '赔率',
    `odds_change` tinyint(1) DEFAULT '0' COMMENT '赔率变化:0未变,1上升,2下降',
    `status` tinyint(1) DEFAULT '1' COMMENT '状态:0停售,1在售,2锁盘',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
    PRIMARY KEY (`id`),
    KEY `idx_match` (`match_id`),
    KEY `idx_bet_type` (`bet_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='竞彩投注项表';

-- -----------------------------------------------------------------------------
-- 11. 竞彩订单表
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `lottery_match_order`;
CREATE TABLE `lottery_match_order` (
    `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `order_no` varchar(50) NOT NULL COMMENT '订单号',
    `user_id` int(10) unsigned NOT NULL COMMENT '用户ID',
    `sport_type` tinyint(1) NOT NULL COMMENT '运动类型:1足球,2篮球',
    `match_id` varchar(50) NOT NULL COMMENT '赛事ID',
    `league_name` varchar(100) NOT NULL COMMENT '联赛名称',
    `home_team` varchar(100) NOT NULL COMMENT '主队',
    `away_team` varchar(100) NOT NULL COMMENT '客队',
    `bet_type` varchar(30) NOT NULL COMMENT '投注类型',
    `bet_option` varchar(50) NOT NULL COMMENT '投注选项',
    `handicap` varchar(20) DEFAULT NULL COMMENT '让球数',
    `odds` decimal(10,4) NOT NULL COMMENT '赔率',
    `bet_amount` decimal(12,2) NOT NULL COMMENT '投注金额',
    `use_gold` tinyint(1) DEFAULT '0' COMMENT '是否使用金币',
    `gold_amount` decimal(12,4) DEFAULT '0.0000' COMMENT '金币抵扣',
    `real_amount` decimal(12,2) DEFAULT '0.00' COMMENT '实际支付',
    `win_amount` decimal(12,2) DEFAULT '0.00' COMMENT '中奖金额',
    `return_amount` decimal(12,2) DEFAULT '0.00' COMMENT '返还金额',
    `status` tinyint(1) DEFAULT '0' COMMENT '状态:0待结算,1已中奖,2未中奖,3取消,4退款',
    `home_score` varchar(10) DEFAULT NULL COMMENT '主队比分',
    `away_score` varchar(10) DEFAULT NULL COMMENT '客队比分',
    `result` varchar(20) DEFAULT NULL COMMENT '赛果:胜/平/负等',
    `settled_at` datetime DEFAULT NULL COMMENT '结算时间',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_order_no` (`order_no`),
    KEY `idx_user` (`user_id`),
    KEY `idx_match` (`match_id`),
    KEY `idx_status` (`status`),
    KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='竞彩订单表';

-- -----------------------------------------------------------------------------
-- 12. 充值记录表
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `lottery_recharge`;
CREATE TABLE `lottery_recharge` (
    `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `order_no` varchar(50) NOT NULL COMMENT '订单号',
    `user_id` int(10) unsigned NOT NULL COMMENT '用户ID',
    `amount` decimal(12,2) NOT NULL COMMENT '充值金额',
    `pay_type` varchar(20) NOT NULL COMMENT '支付方式:wechat,h5,alipay,cloudpay',
    `pay_method` varchar(50) DEFAULT NULL COMMENT '支付子方式',
    `pay_status` tinyint(1) DEFAULT '0' COMMENT '支付状态:0待支付,1已支付,2已取消,3已退款',
    `transaction_id` varchar(100) DEFAULT NULL COMMENT '第三方订单号',
    `notify_data` text DEFAULT NULL COMMENT '回调原始数据',
    `remark` varchar(255) DEFAULT NULL COMMENT '备注',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_order_no` (`order_no`),
    KEY `idx_user` (`user_id`),
    KEY `idx_status` (`pay_status`),
    KEY `idx_transaction` (`transaction_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='充值记录表';

-- -----------------------------------------------------------------------------
-- 13. 提现记录表
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `lottery_withdraw`;
CREATE TABLE `lottery_withdraw` (
    `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `order_no` varchar(50) NOT NULL COMMENT '订单号',
    `user_id` int(10) unsigned NOT NULL COMMENT '用户ID',
    `amount` decimal(12,2) NOT NULL COMMENT '提现金额',
    `fee` decimal(12,2) DEFAULT '0.00' COMMENT '手续费',
    `real_amount` decimal(12,2) DEFAULT '0.00' COMMENT '实际到账',
    `bank_name` varchar(50) DEFAULT NULL COMMENT '银行名称',
    `bank_card` varchar(50) DEFAULT NULL COMMENT '银行卡号',
    `account_name` varchar(100) DEFAULT NULL COMMENT '账户名称',
    `bank_branch` varchar(100) DEFAULT NULL COMMENT '开户行支行',
    `status` tinyint(1) DEFAULT '0' COMMENT '状态:0待审核,1审核通过,2打款中,3已打款,4已拒绝,5已取消',
    `audit_remark` varchar(255) DEFAULT NULL COMMENT '审核备注',
    `audit_at` datetime DEFAULT NULL COMMENT '审核时间',
    `paid_at` datetime DEFAULT NULL COMMENT '打款时间',
    `paid_transaction_id` varchar(100) DEFAULT NULL COMMENT '打款交易号',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_order_no` (`order_no`),
    KEY `idx_user` (`user_id`),
    KEY `idx_status` (`status`),
    KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='提现记录表';

-- -----------------------------------------------------------------------------
-- 14. 用户银行卡表
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `lottery_user_bank`;
CREATE TABLE `lottery_user_bank` (
    `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `user_id` int(10) unsigned NOT NULL COMMENT '用户ID',
    `bank_name` varchar(50) NOT NULL COMMENT '银行名称',
    `bank_card` varchar(50) NOT NULL COMMENT '银行卡号',
    `account_name` varchar(100) NOT NULL COMMENT '账户名称',
    `bank_branch` varchar(100) DEFAULT NULL COMMENT '开户行支行',
    `is_default` tinyint(1) DEFAULT '0' COMMENT '是否默认:0否,1是',
    `status` tinyint(1) DEFAULT '1' COMMENT '状态:0禁用,1正常',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
    PRIMARY KEY (`id`),
    KEY `idx_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='用户银行卡表';

-- -----------------------------------------------------------------------------
-- 15. 系统配置表
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `lottery_config`;
CREATE TABLE `lottery_config` (
    `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `key` varchar(100) NOT NULL COMMENT '配置键',
    `value` text DEFAULT NULL COMMENT '配置值',
    `type` varchar(20) DEFAULT 'string' COMMENT '类型:string,json,number,boolean',
    `group` varchar(50) DEFAULT 'system' COMMENT '分组',
    `remark` varchar(255) DEFAULT NULL COMMENT '备注',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_key` (`key`),
    KEY `idx_group` (`group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='系统配置表';

-- -----------------------------------------------------------------------------
-- 16. 管理员表
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `lottery_admin`;
CREATE TABLE `lottery_admin` (
    `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `username` varchar(50) NOT NULL COMMENT '用户名',
    `password` varchar(255) NOT NULL COMMENT '密码',
    `nickname` varchar(50) DEFAULT NULL COMMENT '昵称',
    `avatar` varchar(255) DEFAULT NULL COMMENT '头像',
    `role_id` int(10) unsigned DEFAULT NULL COMMENT '角色ID',
    `status` tinyint(1) DEFAULT '1' COMMENT '状态:0禁用,1正常',
    `last_login_time` datetime DEFAULT NULL COMMENT '最后登录时间',
    `last_login_ip` varchar(50) DEFAULT NULL COMMENT '最后登录IP',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='管理员表';

-- -----------------------------------------------------------------------------
-- 17. 管理员角色表
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `lottery_admin_role`;
CREATE TABLE `lottery_admin_role` (
    `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `name` varchar(50) NOT NULL COMMENT '角色名称',
    `description` varchar(255) DEFAULT NULL COMMENT '描述',
    `permissions` text DEFAULT NULL COMMENT '权限(JSON)',
    `status` tinyint(1) DEFAULT '1' COMMENT '状态:0禁用,1正常',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='管理员角色表';

-- -----------------------------------------------------------------------------
-- 18. 系统日志表
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `lottery_system_log`;
CREATE TABLE `lottery_system_log` (
    `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `type` varchar(50) NOT NULL COMMENT '日志类型:order,pay,withdraw,admin等',
    `action` varchar(100) NOT NULL COMMENT '操作动作',
    `user_id` int(10) unsigned DEFAULT NULL COMMENT '用户ID(可为管理员)',
    `user_type` tinyint(1) DEFAULT '1' COMMENT '用户类型:1前台用户,2后台管理员',
    `data` text DEFAULT NULL COMMENT '操作数据(JSON)',
    `ip` varchar(50) DEFAULT NULL COMMENT 'IP地址',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    PRIMARY KEY (`id`),
    KEY `idx_type` (`type`),
    KEY `idx_user` (`user_id`),
    KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='系统日志表';


-- =============================================================================
-- 19. 初始化数据
-- =============================================================================

-- 初始化彩种数据
INSERT INTO `lottery_lottery` (`name`, `code`, `icon`, `category`, `play_type`, `status`, `sort`) VALUES
('重庆时时彩', 'cqssc', '🎲', '时时彩', '{"digit5":"五星","digit4_1":"四星","digit3_3":"三星","digit2_2":"二星","direct":"定位胆"}', 1, 100),
('新疆时时彩', 'xjssc', '🎲', '时时彩', '{"digit5":"五星","digit4_1":"四星","digit3_3":"三星","digit2_2":"二星","direct":"定位胆"}', 1, 90),
('江苏快三', 'jsk3', '🎯', '快三', '{"normal":"和值","pair":"三同号","diff_pair":"三不同号","pair_straight":"三连号"}', 1, 80),
('安徽快三', 'ahk3', '🎯', '快三', '{"normal":"和值","pair":"三同号","diff_pair":"三不同号","pair_straight":"三连号"}', 1, 70),
('山东11选5', 'sd11x5', '🎪', '11选5', '{"normal":"任选","direct":"直选","group":"组选"}', 1, 60),
('广东11选5', 'gd11x5', '🎪', '11选5', '{"normal":"任选","direct":"直选","group":"组选"}', 1, 50),
('北京PK10', 'bjpk10', '🏎️', 'PK10', '{"rank":"排名","size":"大小单双"}', 1, 40),
('幸运飞艇', 'xyft', '🚀', 'PK10', '{"rank":"排名","size":"大小单双"}', 1, 30),
('竞彩足球', 'jczq', '⚽', '竞彩足球', '{"spf":"胜平负","rqspf":"让球胜平负","dxq":"大小球","bf":"比分","bqc":"半全场","jqs":"进球数"}', 1, 20),
('竞彩篮球', 'jcl', '🏀', '竞彩篮球', '{"sf":"胜负","rfsf":"让分胜负","dx":"大小分","sfc":"胜分差"}', 1, 10);

-- 初始化系统配置
INSERT INTO `lottery_config` (`key`, `value`, `type`, `group`, `remark`) VALUES

-- 金币相关
('gold_to_rmb_rate', '33000', 'number', 'gold', '金币转人民币比例(33000金币=1元)'),
('sign_gold_min', '100', 'number', 'gold', '签到最低金币'),
('sign_gold_max', '500', 'number', 'gold', '签到最高金币'),
('share_gold', '200', 'number', 'gold', '分享奖励金币'),
('invite_gold', '1000', 'number', 'gold', '邀请奖励金币'),
('ad_gold_min', '50', 'number', 'gold', '看广告最低金币'),
('ad_gold_max', '200', 'number', 'gold', '看广告最高金币'),
('ad_daily_limit', '5', 'number', 'gold', '每日看广告次数上限'),

-- 充值相关
('recharge_min_amount', '10', 'number', 'recharge', '最低充值金额(元)'),
('recharge_max_amount', '50000', 'number', 'recharge', '单笔最高充值金额(元)'),
('recharge_wechat_enabled', '1', 'boolean', 'recharge', '是否开启微信支付'),

-- 提现相关
('withdraw_min_amount', '100', 'number', 'withdraw', '最低提现金额(元)'),
('withdraw_max_amount', '50000', 'number', 'withdraw', '单笔最高提现金额(元)'),
('withdraw_fee_rate', '0', 'number', 'withdraw', '提现手续费率(0-1)'),
('withdraw_daily_limit', '500000', 'number', 'withdraw', '每日提现上限(元)'),
('withdraw_times_daily', '5', 'number', 'withdraw', '每日提现次数上限'),

-- 投注相关
('bet_min_amount', '2', 'number', 'bet', '最低投注金额(元)'),
('bet_max_amount', '50000', 'number', 'bet', '单笔最高投注(元)'),
('bet_daily_limit', '500000', 'number', 'bet', '每日投注上限(元)'),
('order_cancel_enabled', '1', 'boolean', 'bet', '是否允许撤单'),

-- 站点配置
('site_name', '旺财彩票', 'string', 'site', '站点名称'),
('site_logo', '/static/logo.png', 'string', 'site', '站点LOGO'),
('site_domain', '', 'string', 'site', '站点域名'),
('site_icp', '', 'string', 'site', 'ICP备案号'),
('site_kefu_qq', '', 'string', 'site', '客服QQ'),
('site_kefu_wx', '', 'string', 'site', '客服微信'),

-- 第三方配置
('pangolin_app_id', '', 'string', 'third', '穿山甲AppID'),
('pangolin_pos_id', '', 'string', 'third', '穿山甲广告位ID'),
('sports_api_url', '', 'string', 'third', '体育数据API地址'),
('sports_api_key', '', 'string', 'third', '体育数据API密钥'),

-- JWT配置
('jwt_key', 'default_jwt_secret_change_me', 'string', 'jwt', 'JWT密钥(建议修改)'),
('jwt_expire', '604800', 'number', 'jwt', 'JWT过期时间(秒),默认7天'),

-- 微信支付配置
('wechat_appid', '', 'string', 'wechat', '微信AppID'),
('wechat_appsecret', '', 'string', 'wechat', '微信AppSecret'),
('wechat_mch_id', '', 'string', 'wechat', '微信商户号'),
('wechat_mch_key', '', 'string', 'wechat', '微信商户密钥'),
('wechat_notify_url', '', 'string', 'wechat', '微信支付回调地址'),

-- 开关配置
('register_enabled', '1', 'boolean', 'switch', '是否允许注册'),
('login_enabled', '1', 'boolean', 'switch', '是否允许登录'),
('maintenance_mode', '0', 'boolean', 'switch', '维护模式');

-- 初始化管理员
INSERT INTO `lottery_admin` (`username`, `password`, `nickname`, `role_id`, `status`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '超级管理员', 1, 1);

-- 初始化管理员角色
INSERT INTO `lottery_admin_role` (`name`, `description`, `permissions`, `status`) VALUES
('超级管理员', '拥有所有权限', '{"all":true}', 1),
('财务', '财务管理', '{"recharge":true,"withdraw":true,"order":true,"statistics":true}', 1),
('客服', '用户管理', '{"user":true,"order":true,"message":true}', 1);

-- =============================================================================
-- 20. 初始化期号数据(示例)
-- =============================================================================
-- INSERT INTO `lottery_period` (`lottery_code`, `period`, `open_code`, `open_time`, `bet_end_time`, `status`) VALUES
-- ('cqssc', '20260212001', '3,5,8,1,9', '2026-02-12 10:00:00', '2026-02-12 09:55:00', 1);

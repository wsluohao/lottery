<template>
  <view class="match-container">
    <!-- 顶部导航 -->
    <view class="tab-bar">
      <view 
        class="tab-item" 
        :class="{ active: activeTab === 'football' }"
        @click="activeTab = 'football'"
      >
        ⚽ 足球
      </view>
      <view 
        class="tab-item" 
        :class="{ active: activeTab === 'basketball' }"
        @click="activeTab = 'basketball'"
      >
        🏀 篮球
      </view>
    </view>
    
    <!-- 日期筛选 -->
    <scroll-view class="date-scroll" scroll-x>
      <view 
        class="date-item" 
        v-for="(date, idx) in dateList" 
        :key="idx"
        :class="{ active: selectedDate === date.value }"
        @click="selectedDate = date.value"
      >
        <text class="date-week">{{ date.week }}</text>
        <text class="date-day">{{ date.day }}</text>
      </view>
    </scroll-view>
    
    <!-- 赛事列表 -->
    <view class="match-list">
      <view 
        class="match-card"
        v-for="match in matchList"
        :key="match.id"
        @click="toMatchDetail(match)"
      >
        <view class="match-header">
          <text class="league-name">{{ match.league_name }}</text>
          <text class="match-time">{{ match.time }}</text>
        </view>
        
        <view class="teams">
          <view class="team home">
            <text class="team-name">{{ match.home_team }}</text>
          </view>
          <view class="vs">
            <text class="score" v-if="match.status === 2">{{ match.home_score }} - {{ match.away_score }}</text>
            <text class="vs-text" v-else>VS</text>
          </view>
          <view class="team away">
            <text class="team-name">{{ match.away_team }}</text>
          </view>
        </view>
        
        <view class="bet-options" v-if="match.status === 0">
          <view class="bet-item" @click.stop="addBet(match, '胜', match.odds_win)">
            <text class="option-name">主胜</text>
            <text class="odds">{{ match.odds_win }}</text>
          </view>
          <view class="bet-item" @click.stop="addBet(match, '平', match.odds_draw)">
            <text class="option-name">平</text>
            <text class="odds">{{ match.odds_draw }}</text>
          </view>
          <view class="bet-item" @click.stop="addBet(match, '客胜', match.odds_lose)">
            <text class="option-name">客胜</text>
            <text class="odds">{{ match.odds_lose }}</text>
          </view>
        </view>
        
        <view class="bet-status" v-else>
          <text :class="['status-text', match.status === 2 ? 'ended' : '']">
            {{ match.status === 1 ? '比赛中' : '已结束' }}
          </text>
        </view>
      </view>
    </view>
    
    <!-- 底部投注栏 -->
    <view class="bet-bar" v-if="betList.length > 0">
      <view class="bet-bar-header" @click="showBetPanel = !showBetPanel">
        <text class="bet-count">已选 {{ betList.length }} 场</text>
        <text class="bet-total">可赢: ¥{{ potentialWin }}</text>
        <text class="bet-arrow">{{ showBetPanel ? '收起' : '展开' }}</text>
      </view>
      
      <view class="bet-panel" v-if="showBetPanel">
        <view class="bet-item-row" v-for="(bet, idx) in betList" :key="idx">
          <text class="bet-info">{{ bet.home }} vs {{ bet.away }}</text>
          <text class="bet-option">{{ bet.option }}</text>
          <text class="bet-odds">@{{ bet.odds }}</text>
          <text class="bet-remove" @click="removeBet(idx)">×</text>
        </view>
        
        <view class="bet-actions">
          <view class="bet-input-wrap">
            <text class="input-label">投注金额</text>
            <input 
              class="bet-input" 
              type="number" 
              v-model="betAmount" 
              placeholder="最低10元"
            />
          </view>
          <view class="bet-btn" @click="submitBet">投注</view>
        </view>
      </view>
    </view>
    
    <TabBar />
  </view>
</template>

<script setup>
import { ref, computed } from 'vue'
import TabBar from '../../components/TabBar.vue'

const activeTab = ref('football')
const selectedDate = ref('')
const showBetPanel = ref(false)
const betAmount = ref(100)
const betList = ref([])

// 生成日期列表
const dateList = computed(() => {
  const dates = []
  const now = new Date()
  const weeks = ['周日', '周一', '周二', '周三', '周四', '周五', '周六']
  
  for (let i = 0; i < 7; i++) {
    const d = new Date(now)
    d.setDate(d.getDate() + i)
    dates.push({
      week: weeks[d.getDay()],
      day: d.getDate(),
      value: `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`
    })
  }
  return dates
})
if (dateList.value.length > 0) {
  selectedDate.value = dateList.value[0].value
}

// 模拟赛事数据
const matchList = ref([
  {
    id: 1,
    league_name: '英超',
    home_team: '利物浦',
    away_team: '阿森纳',
    time: '20:30',
    home_score: '',
    away_score: '',
    status: 0,
    odds_win: 2.35,
    odds_draw: 3.45,
    odds_lose: 2.85
  },
  {
    id: 2,
    league_name: '英超',
    home_team: '曼联',
    away_team: '切尔西',
    time: '23:00',
    home_score: '',
    away_score: '',
    status: 0,
    odds_win: 2.10,
    odds_draw: 3.30,
    odds_lose: 3.20
  },
  {
    id: 3,
    league_name: '西甲',
    home_team: '巴萨',
    away_team: '皇马',
    time: '03:45',
    home_score: '2',
    away_score: '1',
    status: 2,
    odds_win: 2.50,
    odds_draw: 3.60,
    odds_lose: 2.60
  }
])

const potentialWin = computed(() => {
  if (betList.value.length === 0) return '0.00'
  let totalOdds = 1
  betList.value.forEach(bet => {
    totalOdds *= bet.odds
  })
  return (totalOdds * betAmount.value).toFixed(2)
})

const toMatchDetail = (match) => {
  uni.navigateTo({ url: `/pages/match/detail?id=${match.id}` })
}

const addBet = (match, option, odds) => {
  // 检查是否已选择同场比赛
  const existIdx = betList.value.findIndex(bet => bet.id === match.id)
  if (existIdx > -1) {
    betList.value.splice(existIdx, 1)
  }
  
  betList.value.push({
    id: match.id,
    home: match.home_team,
    away: match.away_team,
    option,
    odds
  })
  showBetPanel.value = true
}

const removeBet = (idx) => {
  betList.value.splice(idx, 1)
}

const submitBet = () => {
  if (betList.value.length === 0) {
    uni.showToast({ title: '请选择投注', icon: 'none' })
    return
  }
  
  if (!betAmount.value || betAmount.value < 10) {
    uni.showToast({ title: '最低投注10元', icon: 'none' })
    return
  }
  
  uni.showModal({
    title: '确认投注',
    content: `投注 ${betAmount.value} 元，若中奖可赢 ${potentialWin.value} 元`,
    success: (res) => {
      if (res.confirm) {
        uni.showToast({ title: '投注成功', icon: 'success' })
        betList.value = []
        betAmount.value = 100
      }
    }
  })
}
</script>

<style lang="scss" scoped>
.match-container {
  padding-bottom: 200rpx;
}

.tab-bar {
  background: #fff;
  display: flex;
  border-bottom: 1rpx solid #eee;
  
  .tab-item {
    flex: 1;
    padding: 24rpx;
    text-align: center;
    font-size: 28rpx;
    color: #666;
    
    &.active {
      color: #e74c3c;
      border-bottom: 4rpx solid #e74c3c;
    }
  }
}

.date-scroll {
  background: #fff;
  white-space: nowrap;
  padding: 20rpx 0;
  border-bottom: 1rpx solid #eee;
  
  .date-item {
    display: inline-block;
    padding: 16rpx 30rpx;
    text-align: center;
    margin: 0 10rpx;
    border-radius: 12rpx;
    background: #f5f5f5;
    
    &.active {
      background: linear-gradient(135deg, #e74c3c, #c0392b);
      
      .date-week, .date-day {
        color: #fff;
      }
    }
    
    .date-week {
      font-size: 22rpx;
      color: #999;
      display: block;
    }
    
    .date-day {
      font-size: 28rpx;
      color: #333;
      font-weight: bold;
    }
  }
}

.match-list {
  padding: 20rpx;
}

.match-card {
  background: #fff;
  border-radius: 16rpx;
  padding: 24rpx;
  margin-bottom: 20rpx;
}

.match-header {
  display: flex;
  justify-content: space-between;
  margin-bottom: 20rpx;
  
  .league-name {
    font-size: 24rpx;
    color: #666;
  }
  
  .match-time {
    font-size: 24rpx;
    color: #999;
  }
}

.teams {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 20rpx;
  
  .team {
    flex: 1;
    text-align: center;
    
    &.home {
      text-align: left;
    }
    
    &.away {
      text-align: right;
    }
    
    .team-name {
      font-size: 32rpx;
      font-weight: bold;
      color: #333;
    }
  }
  
  .vs {
    padding: 0 30rpx;
    
    .score {
      font-size: 36rpx;
      font-weight: bold;
      color: #e74c3c;
    }
    
    .vs-text {
      font-size: 28rpx;
      color: #999;
    }
  }
}

.bet-options {
  display: flex;
  gap: 20rpx;
  border-top: 1rpx solid #f5f5f5;
  padding-top: 20rpx;
  
  .bet-item {
    flex: 1;
    background: #f8f8f8;
    border-radius: 12rpx;
    padding: 20rpx;
    text-align: center;
    
    .option-name {
      font-size: 26rpx;
      color: #666;
      display: block;
    }
    
    .odds {
      font-size: 32rpx;
      color: #e74c3c;
      font-weight: bold;
      margin-top: 8rpx;
    }
  }
}

.bet-status {
  text-align: center;
  padding-top: 20rpx;
  
  .status-text {
    font-size: 26rpx;
    color: #27ae60;
    
    &.ended {
      color: #999;
    }
  }
}

.bet-bar {
  position: fixed;
  bottom: 100rpx;
  left: 0;
  right: 0;
  background: #fff;
  border-top: 1rpx solid #eee;
  z-index: 99;
}

.bet-bar-header {
  padding: 20rpx 30rpx;
  display: flex;
  align-items: center;
  
  .bet-count {
    font-size: 26rpx;
    color: #666;
  }
  
  .bet-total {
    flex: 1;
    font-size: 28rpx;
    color: #27ae60;
    font-weight: bold;
    margin-left: 20rpx;
  }
  
  .bet-arrow {
    font-size: 26rpx;
    color: #999;
  }
}

.bet-panel {
  border-top: 1rpx solid #f5f5f5;
  padding: 20rpx 30rpx;
}

.bet-item-row {
  display: flex;
  align-items: center;
  padding: 16rpx 0;
  border-bottom: 1rpx solid #f5f5f5;
  
  .bet-info {
    flex: 1;
    font-size: 24rpx;
    color: #666;
  }
  
  .bet-option {
    font-size: 24rpx;
    color: #e74c3c;
    margin-right: 16rpx;
  }
  
  .bet-odds {
    font-size: 24rpx;
    color: #999;
    margin-right: 16rpx;
  }
  
  .bet-remove {
    font-size: 32rpx;
    color: #999;
  }
}

.bet-actions {
  display: flex;
  align-items: center;
  margin-top: 20rpx;
  
  .bet-input-wrap {
    flex: 1;
    display: flex;
    align-items: center;
    
    .input-label {
      font-size: 26rpx;
      color: #666;
      margin-right: 16rpx;
    }
    
    .bet-input {
      flex: 1;
      border: 2rpx solid #eee;
      border-radius: 8rpx;
      padding: 16rpx;
      font-size: 28rpx;
    }
  }
  
  .bet-btn {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: #fff;
    padding: 20rpx 60rpx;
    border-radius: 10rpx;
    font-size: 28rpx;
    margin-left: 20rpx;
  }
}
</style>

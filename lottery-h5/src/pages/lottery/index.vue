<template>
  <view class="lottery-container">
    <view class="search-bar">
      <input 
        class="search-input" 
        type="text" 
        v-model="keyword"
        placeholder="搜索彩种名称"
      />
    </view>
    
    <view class="category-tabs">
      <view 
        class="tab-item" 
        :class="{ active: activeTab === 0 }"
        @click="activeTab = 0"
      >
        全部
      </view>
      <view 
        class="tab-item" 
        :class="{ active: activeTab === 1 }"
        @click="activeTab = 1"
      >
        热门
      </view>
      <view 
        class="tab-item" 
        :class="{ active: activeTab === 2 }"
        @click="activeTab = 2"
      >
        时时彩
      </view>
      <view 
        class="tab-item" 
        :class="{ active: activeTab === 3 }"
        @click="activeTab = 3"
      >
        快三
      </view>
      <view 
        class="tab-item" 
        :class="{ active: activeTab === 4 }"
        @click="activeTab = 4"
      >
        11选5
      </view>
    </view>
    
    <view class="lottery-list">
      <view 
        class="lottery-card"
        v-for="item in filteredList"
        :key="item.id"
        @click="toBet(item)"
      >
        <view class="card-left">
          <text class="icon">{{ item.icon }}</text>
          <view class="info">
            <text class="name">{{ item.name }}</text>
            <text class="period">第{{ item.period }}期</text>
          </view>
        </view>
        <view class="card-right">
          <view class="countdown" v-if="item.countdown">
            <text class="label">距离开奖</text>
            <text class="time">{{ item.countdown }}</text>
          </view>
          <view class="status">
            <text class="status-text" :class="item.status">{{ item.statusText }}</text>
          </view>
          <view class="bet-btn" @click.stop="toBet(item)">投注</view>
        </view>
      </view>
    </view>
    
    <TabBar />
  </view>
</template>

<script setup>
import { ref, computed } from 'vue'
import TabBar from '../../components/TabBar.vue'

const keyword = ref('')
const activeTab = ref(0)

const lotteryList = ref([
  { id: 1, name: '重庆时时彩', icon: '🎲', category: '时时彩', period: '20260212023', countdown: '05:32', status: 'open', statusText: '立即投注' },
  { id: 2, name: '新疆时时彩', icon: '🎲', category: '时时彩', period: '20260212045', countdown: '02:15', status: 'open', statusText: '立即投注' },
  { id: 3, name: '江苏快三', icon: '🎯', category: '快三', period: '20260212008', countdown: '00:45', status: 'warning', statusText: '即将开奖' },
  { id: 4, name: '安徽快三', icon: '🎯', category: '快三', period: '20260212012', countdown: '08:20', status: 'open', statusText: '立即投注' },
  { id: 5, name: '山东11选5', icon: '🎪', category: '11选5', period: '2026021223', countdown: '12:30', status: 'open', statusText: '立即投注' },
  { id: 6, name: '广东11选5', icon: '🎪', category: '11选5', period: '2026021245', countdown: '15:00', status: 'open', statusText: '立即投注' },
  { id: 7, name: '北京PK10', icon: '🏎️', category: 'PK10', period: '745231', countdown: '03:22', status: 'open', statusText: '立即投注' },
  { id: 8, name: '幸运飞艇', icon: '🚀', category: 'PK10', period: '20260212056', countdown: '01:30', status: 'warning', statusText: '即将开奖' },
])

const filteredList = computed(() => {
  let list = lotteryList.value
  
  if (keyword.value) {
    list = list.filter(item => item.name.includes(keyword.value))
  }
  
  return list
})

const toBet = (item) => {
  uni.navigateTo({ url: `/pages/lottery/bet?id=${item.id}&name=${item.name}` })
}
</script>

<style lang="scss" scoped>
.lottery-container {
  padding-bottom: 120rpx;
}

.search-bar {
  background: #fff;
  padding: 20rpx 30rpx;
  
  .search-input {
    background: #f5f5f5;
    border-radius: 40rpx;
    padding: 16rpx 30rpx;
    font-size: 28rpx;
  }
}

.category-tabs {
  background: #fff;
  padding: 20rpx 10rpx;
  display: flex;
  overflow-x: auto;
  border-bottom: 1rpx solid #f0f0f0;
  
  .tab-item {
    padding: 16rpx 30rpx;
    font-size: 28rpx;
    color: #666;
    white-space: nowrap;
    
    &.active {
      color: #e74c3c;
      background: rgba(231, 76, 60, 0.1);
      border-radius: 30rpx;
    }
  }
}

.lottery-list {
  padding: 20rpx;
}

.lottery-card {
  background: #fff;
  border-radius: 16rpx;
  padding: 30rpx;
  margin-bottom: 20rpx;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.card-left {
  display: flex;
  align-items: center;
  
  .icon {
    font-size: 64rpx;
    margin-right: 20rpx;
  }
  
  .info {
    display: flex;
    flex-direction: column;
  }
  
  .name {
    font-size: 32rpx;
    font-weight: bold;
    color: #333;
  }
  
  .period {
    font-size: 24rpx;
    color: #999;
    margin-top: 8rpx;
  }
}

.card-right {
  display: flex;
  align-items: center;
  gap: 20rpx;
  
  .countdown {
    text-align: right;
    
    .label {
      font-size: 22rpx;
      color: #999;
      display: block;
    }
    
    .time {
      font-size: 28rpx;
      color: #e74c3c;
      font-weight: bold;
    }
  }
  
  .status-text {
    font-size: 24rpx;
    color: #999;
    
    &.warning {
      color: #f39c12;
    }
    
    &.open {
      color: #27ae60;
    }
  }
  
  .bet-btn {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: #fff;
    padding: 16rpx 40rpx;
    border-radius: 40rpx;
    font-size: 28rpx;
  }
}
</style>

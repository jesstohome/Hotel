<template>
    <div class="basic_wrap">
        <div class="red_top_bg">
            <div class="back_left" @click="$router.back()"></div>
            <div class="big_tit">{{pname}}</div>
        </div>
		<div class="user_yw" style="display: flex;justify-content: space-between;font-size: 16px;">
			<div>
				<div style="color: red;">{{money}}</div>
				<div style="font-weight: bold;margin-top: 10px;">{{$t('benjin')}}</div>
			</div>
			<div>
				<div style="color: red;">{{pay}}</div>
				<div style="font-weight: bold;margin-top: 10px;">{{$t('yingli')}}</div>
			</div>
			<div>
				<div style="color: red;" v-if="status == 0">{{$t('jinxing')}}</div>
				<div style="color: green;" v-else-if="status == 2">{{$t('weizhifu')}}</div>
				<div style="color: red;" v-else>{{$t('wancheng')}}</div>
				<div style="font-weight: bold;margin-top: 10px;">{{$t('zhuangtai')}}</div>
			</div>
			
		</div>
        <van-empty :description="$t('item.noData')" v-if="listShow" />
        <div class="detail_box">
            <div class="item" v-for="item in data" @click="$router.push('/roomlist/'+item.id)">
                <div class="de_wrap">
                    <div class="tit">{{item.name}}  
						<span style="color: red;">x{{item.num}}</span> 
						<span style="margin-left: 20px;color: red;" v-if="item.status == 1">{{$t('wancheng')}}</span>
						<span style="margin-left: 20px;color: green;" v-else-if="item.status == 2">{{$t('weizhifu')}}</span>
						<span style="margin-left: 20px;color: red;"  v-else>{{$t('jinxing')}}</span>
					</div>
                    <p class="time">{{item.time}}</p>
                </div>
                <div style="color: green;line-height: 18px;">
					<div>{{item.money}}</div>
					<div>{{$t('danjia')}}</div>
				</div>
            </div>
        </div>
		<div class="item_btn">
			<button v-if="zhifu == 0" type="button" @click="buy()">{{$t('lijizhifu')}}</button>
		</div>
    </div>
</template>

<script>
    import Vue from 'vue';
    import Fetch from '../../utils/fetch'
    import {
        DropdownMenu,
        DropdownItem
    } from 'vant';

    import { Empty } from 'vant';

    Vue.use(Empty);
    Vue.use(DropdownMenu).use(DropdownItem);

    export default {
        name: "orderlist",
        data() {
            return {
				lang:this.$i18n.locale||"zh_cn",
                data: [],
                list: {},
                account: 0,
                option: [],
                listShow:false,
                funds: 0,
                userName:'',
				pid:'',
				pname:'',
				money:0,
				pay:0,
				status:0,
				zhifu:1
            };
        },
        created() {
            this.$parent.footer('user', false);
			this.pid = this.$router.history.current.params.id
			this.pname = this.$router.history.current.params.name
        },
        mounted() {
            this.orderinfo()
        },
        methods: {
            orderinfo() {
				Fetch('/user/orderinfo',{
					id: this.pid
				}).then(r=>{
					this.data = r.data.list;
					this.money = r.data.money
					this.pay = r.data.pay
					this.status = r.data.status
					this.zhifu = r.data.zhifu
					this.showError(r.data.list.length);
				})
            },
			buy() {
				Fetch('/user/buyroom',{
					id: this.pid
				}).then(r=>{
					this.orderinfo()
				})
			},
            showError(len){
                len == 0 ? this.listShow = true : this.listShow = false
            }
        }
    };
</script>

<style lang="less" scoped>
	.item_btn {
		left: 15px;
		right: 15px;
		position: absolute;
		bottom: 15px;
		button {
			width: 100%;
			color: #e93827;
			padding: 12px 5px;
			border-radius: 5px;
			border: 1px solid #e93827;
			background: #FFFFFF;
		}
	}
    .red_top_bg {
        height: 168px;
        // background-image: url(../images/user/moneybag/bg.png);
        position: fixed;
		background-position: center;
		background-repeat: no-repeat;
		background-size: 100% 100%;
    }
	.user_yw{
		text-align: center;
		position: absolute;
		top: 74px;
		background: #FFFFFF;
		left: 15px;
		right: 15px;
		border-radius: 5px;
		padding: 15px;
		box-shadow:  2px 2px 5px rgba(115, 115, 115, 0.35);
	}
	.user_zrzc{
		text-align: center;
		display: flex;
		justify-content: space-between;
		text-align: center;
		margin-top: 17px;
		span{
			width: 135px;
			
			color: #FFFFFF;
			margin: 0px 12px;
			padding: 10px;
			font-size: 12px;
			line-height: 15px;
			color: #fff;
			border-radius: 5px;
		}
		
		span:nth-child(1) {
			background: #ff5451;
		}
		
		span:nth-child(2) {
			background: #04c382;
		}
	}

    .detail_box {
        background: rgba(255, 255, 255, 1);
        margin-top: 174px;
        .item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 15px;
            border-bottom: 1px solid #ECECEC;

            .de_wrap {
                flex: 2;

                .tit {
                    font-size: 12px;
                    color: #333333;
                    line-height: 18px;
                    font-weight: bold;
                }

                .time {
                    font-size: 12px;
                    color: #999999;
                    line-height: 18px;
                }
            }

            .price {
                flex: 1;
                font-size: 12px;
                line-height: 28px;
                font-weight: bold;
                text-align: right;
                color: #e82637;
                white-space: nowrap;
                &.del {
                    color: #3FAF3E;
                }
            }
        }
    }
</style>

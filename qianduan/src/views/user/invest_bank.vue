<template>
	<div class="bankrecharge_wrap">
		<div class="red_top_bg">
			<div class="back_left" @click="$router.push('/user')"></div>
			<div class="big_tit">{{ data.payment.bank }}</div>
		</div>
		<div class="bank_detail">
			<div class="item">
				<p class="info">
				{{$t('invest_qrcode.amount')}}
				<span>{{$t('utils.moneyMark')}}{{money}}</span>
				<span>{{actualAmount}}</span>
				</p>
			</div>
			<div class="item">
				<p class="info">{{$t('invest_bank.name')}}
				<span>{{ data.payment.username }}</span></p>
				<div class="copy_btn" v-clipboard="() => data.payment.username " v-clipboard:success="copy">
					{{$t('invest_bank.copy')}}
				</div>
			</div>
			<div class="item">
				<p class="info">{{$t('invest_bank.account')}}
				<span>{{ data.payment.account }}</span></p>
				<div class="copy_btn" v-clipboard="() => data.payment.account " v-clipboard:success="copy">
					{{$t('invest_bank.copy')}}
				</div>
			</div>
			<div class="item">
				<p class="info">{{$t('invest_bank.bank')}}
				<span>{{ data.payment.bank }}</span></p>
				<div class="copy_btn" v-clipboard="() => data.payment.bank " v-clipboard:success="copy">
					{{$t('invest_bank.copy')}}
				</div>
			</div>
			<div class="qrcode">
				<div>{{$t('jietuzhengming')}}</div>
				<div class="qrcode_img">
					<img v-if="img" :src="Api.commonUrl + img" alt="">
					<van-uploader v-else v-model="fileList" multiple :max-count="1" class="upload" :max-size="4 * 1024 * 1024" @oversize="onOversize" :after-read="afterRead"
						:before-read="beforeRead">
					</van-uploader>
				</div>
			</div>
			<!-- <div class="item">
				<p class="info">付款人：<input type="text" v-model.trim="pay_user" placeholder="请输入付款人"></p>
			</div>
			<div class="item">
				<p class="info">附言：<input type="text" v-model.trim="pay_remark" placeholder="请输入充值附言"></p>
			</div> -->
		</div>
		<div class="basic_btn" @click="submitBtn">{{$t('utils.submit')}}</div>
	</div>
</template>

<script>
	import Vue from "vue";
	import {
		Overlay,Uploader,Button,DropdownMenu, DropdownItem,Toast
	} from "vant";
	import Fetch from "../../utils/fetch";
	import Clipboard from "v-clipboard";
	import Api from "../../interface/index";
	import axios from 'axios'

	Vue.use(Overlay).use(Uploader).use(Button).use(DropdownMenu).use(DropdownItem).use(Clipboard);

	export default {
		name: "invest_bank",
		data() {
			return {
				Api:Api,
				data: {},
				pay_user: '',
				pay_remark: '',
				money: 0,
				actualAmount:'',
				img:'',
				fileList: [],
			};
		},
		created() {
			this.$parent.footer("user", false);
		},
		mounted() {
			this.money = this.$route.query.money ? this.$route.query.money : "";
			this.start();
		},
		methods: {
			copy() {
				this.$toast({
					background: "#07c160",
					message: this.$t('invest_qrcode.copySucceeded'),
				});
			},
			start() {
				Fetch("/user/recharge_type", {
					money: this.$route.query.money ? this.$route.query.money : "",
					id:this.$route.query.id ? this.$route.query.id : ""
				}).then((r) => {
					this.data = r.data;
					this.changeAmount();
				});
			},
			submitBtn() {
				if(!this.img){
					this.$toast({
						background: "#07c160",
						message: this.$t('jietuzhengming'),
					});
					return false;
				}
				Fetch("/user/recharge_apply", {
					id: this.data.orderId,
					img:this.img
				}).then((r) => {
					if (r.code == 1) {
						this.$toast({
							background: "#07c160",
							message: this.$t('invest_qrcode.submittedSuccessfully'),
						});
						this.$router.replace("/moneybag");
					}
				});
			},
			changeAmount() {
				var num = 2;
				if (this.data.payment.type == 1) {
					if (this.data.payment.rate > 10000) {
						num = 8;
					} else if (this.data.payment.rate > 1000) {
						num = 6;
					} else if (this.data.payment.rate > 10) {
						num = 4;
					}
					this.actualAmount = "(≈" + (this.money / this.data.payment.rate).toFixed(num) + this.data.payment.mark+")";
				} else {
					this.actualAmount = "(≈" + this.data.payment.mark + (this.money / this.data.payment.rate).toFixed(num)+")";
				}
			},
			onOversize(file) {
			    this.$toast(this.$t('account.within2megabytes'));
			},
			beforeRead(file) {
			    if (file.type !== 'image/jpeg' && file.type !== 'image/jpg' && file.type !== 'image/png') {
			        this.$toast(this.$t('account.supportPicture'));
			        return false;
			    }
			    return true;
			},
			afterRead(file) {
				console.log(this.fileList.url)
			    let formData = new FormData();
				formData.append('language', this.$i18n.locale||"zh_cn");
			    formData.append('file', file.file);
			    formData.append('id', this.$router.history.current.params.id);
				formData.append('token', localStorage.getItem('token'));
				Toast.loading({
					forbidClick: true,
					duration: 20000
				});
			    axios.post(Api.commonUrl+"/api/index/bank_link_upload", formData).then((r) => {
					Toast.clear();
					if (r.data.code === 1) {
						console.log(this.fileList.url)
						this.img = r.data.data;
			        } else {
			            if (r.data.info) {
			                this.$toast(r.data.info);
			            } else {
			                this.$toast(this.$t('account.uploadFail'));
			            }
			        }
			    });
			}
		},
	};
</script>

<style lang="less" scoped>
	/deep/ .van-dropdown-menu__bar {
			box-shadow:none;
	       // position: relative;
	       // z-index: 10;
	       // height: 34px;
	       // border: 1px solid #D9D9D9;
	       // border-radius: 4px;
	       // text-align: left;
	   }
	//    /deep/ .van-dropdown-item--down {
	//        margin: 0 auto;
	//        z-index: 12;
	//        transform: translateX(4px);
	//    }
	
	   // /deep/ .van-dropdown-menu__item {
	   //     justify-content: flex-start;
	   //     color: #ccc;
	   //     background-color: #fff;
	   // }
	
	//    /deep/ .van-dropdown-menu__title {
	//        width: 100%;
	//    }
	
	//    /deep/ .van-dropdown-menu__title::after {
	//        width: 13px;
	//        height: 22px;
	//        transform: none;
	//        background: url(../../assets/images/drop.png) no-repeat center center;
	//        background-size: 100% 100%;
	//        border: none;
	//        opacity: 1;
	//        margin-top: -11px;
	//        right: 10px;
	//    }
	
	//    /deep/ .van-cell {
	//        padding: 5px 8px;
	//    }
	
	//    /deep/ .van-cell__title {
	//        flex: 3;
	//        white-space: normal;
	//    }
	
	//    /deep/ .van-ellipsis {
	//        color: #000;
	//    }
	
	//    /deep/ .van-dropdown-item__option {
	//        color: #ccc;
	//        border: 1px solid #D9D9D9;
	//        border-bottom: none;
	//        border-radius: 4px;
	//    }
	
	//    /deep/ .van-dropdown-item__option:last-child {
	//        border-bottom: 1px solid #D9D9D9;
	//    }
	
	//    /deep/ .van-dropdown-item__option--active.van-dropdown-item__option {
	//        color: #000;
	
	//        .van-dropdown-item__icon {
	//            color: #E96259;
	//        }
	//    }
		/deep/ .van-button--primary {
		    background-color: transparent;
		    border: none;
		    width: 250px;
		    height: 150px;
		}
		/deep/ .van-uploader__input-wrapper {
		    width: 100%;
		}
		/deep/ .van-uploader__wrapper{
			width: 250px;
			height: 150px;
		}
		/deep/ .van-uploader__upload{
			width: 250px;
			height: 150px;
			margin:0;
		}
		/deep/ .van-uploader__preview{
			margin:0;
		}
		/deep/ .van-uploader__preview-image{
			width: 250px;
			height: 150px;
		}
	.bankrecharge_wrap {
		background: #f5f5f5 !important;
		width: 100%;
		height: 100%;
		position: fixed;
	}
	.red_top_bg{
		background: #21a1fb;
	}
	.bank_detail {
		width: 96%;
		margin-left: 2%;
		background: rgba(255, 255, 255, 1);
		box-shadow: 0px 2px 9px 2px rgba(160, 160, 160, 0.15);
		border-radius: 6px;
		margin-top: 12px;
		padding: 30px 16px;
		font-size: 14px;

		.item {
			height: 52px;
			border-bottom: 1px solid #ececec;
			line-height: 52px;
			display: flex;
			justify-content: space-between;
			align-items: center;

			.info {
				font-weight: bold;
				color: #000;
				span:nth-child(1){
					font-weight: initial;
				}
				span:nth-child(2){
					color: #999;
					font-size: 14px;
				}
			}

			.copy_btn {
				color: #3d96ff;
				font-size: 12px;
			}
		}
	}

	.warming {
		margin-top: 17px;
		padding: 0 14px;

		.tit {
			font-size: 14px;
			color: rgba(0, 0, 0, .8);
			line-height: 20px;
			font-weight: bold;
		}

		.content {
			font-size: 12px;
			color: rgba(0, 0, 0, .6);
			line-height: 17px;
			margin-top: 9px;
		}
	}

	.basic_btn {
		margin: 30px auto 0 auto;
		background: linear-gradient(90deg, #672ee4 0%, #16b4ff 100%);
	}
	.qrcode{
		padding-top: 10px;
		padding-bottom: 10px;
		text-align: center;
		div{
			color: #999;
			font-size: 14px;
			margin-bottom: 20px;
		}
		.upload{
			width: 100%;
			height: 100%;
		}
		.qrcode_img{
			width: 250px;
			height: 150px;
			margin: 0 auto;
			background: linear-gradient(to left, #999, #999) left top no-repeat, 
						linear-gradient(to bottom, #999, #999) left top no-repeat, 
						linear-gradient(to left, #999, #999) right top no-repeat,
						linear-gradient(to bottom, #999, #999) right top no-repeat, 
						linear-gradient(to left, #999, #999) left bottom no-repeat,
						linear-gradient(to bottom, #999, #999) left bottom no-repeat,
						linear-gradient(to left, #999, #999) right bottom no-repeat,
						linear-gradient(to left, #999, #999) right bottom no-repeat;
			background-size: 1px 20px, 20px 1px, 1px 20px, 20px 1px; 
			span{
				line-height: 220px;
			}
			img{
				width: 250px;
				height: 150px;
				position: relative;
			}
		}
	}
</style>

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\PayController;
use App\Http\Controllers\API\BossController;
use App\Http\Controllers\API\ActionController;
use App\Http\Controllers\API\CoinController;
use App\Http\Controllers\API\AirController;
use App\Http\Controllers\API\AdminFunctionController;
use App\Http\Controllers\Purchase\GetUser;
use App\Http\Controllers\Purchase\PurchaseData;
use App\Http\Controllers\Purchase\PurchaseAirtime;
use App\Http\Controllers\Purchase\PurchaseBill;
use App\Http\Controllers\Purchase\Special;
use App\Http\Controllers\Purchase\PurchaseTv;
use App\Http\Controllers\API\TransController;
use App\Http\Controllers\API\SelectController;
use App\Http\Controllers\APP\G;
use App\Http\Controllers\API\EditBanks;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/account/my-account/{id}', [AuthController::class, 'account']);
Route::get('/notifications/{id}/see/boy/all/notif/get', [AuthController::class, 'GetNotif']);
Route::get('/delete/get/transaction/{id}/get/item', [AuthController::class, 'DelNotif']);
Route::post('/hhh/okay/they/get/otp/boy/the/gdeveloper/reset/pass/word/ghehtye/jhdhjiw/Master', [AuthController::class, 'Reset']);
Route::post('/forgot/password/get/gdev/online/see/system/get/see', [AuthController::class, 'ForgotPass']);
Route::get('/me/all/admin/ase/ingp/info/all/get/{id}/we/see/now/okay', [BossController::class,'SiteInfo']);
Route::post('/put/the/payment/keys/by/{id}/see/godly/okay', [BossController::class,'PaymentKeys']);
Route::get('/get/the/payment/keys/by/{id}/see/godly/okay/fidiff', [BossController::class,'GodlyRetrieve']);
Route::get('/checking/mon/account/retrive/{id}/godly/check', [BossController::class,'AllSettings']);
Route::post('/check/whether/submit/data/locking/unlock/{id}/making/it/vtu', [BossController::class, 'CheckLock']);
Route::get('/check/whether/get/{id}/reciecve/see/gwt/lock/serve', [BossController::class,'GetLock']);
Route::post('/okay/creation/new/data/plan/see/{id}/we/get/see/okay/get/see/okay', [BossController::class, 'CreateDataPlan']);
Route::post('/okay/creation/new/bill/plan/see/{id}/we/stay/calm/okay/get/see/okay', [BossController::class, 'CreateBillPlan']);
Route::post('/save/details/cable/plan/new/get/we/need/{id}/see/move/they/programmer', [BossController::class,'CreateCablePlan']);
Route::get('/get/we/see/{id}/getting/data', [BossController::class,'GettingData']);
Route::get('/get/we/see/{id}/getting/bill', [BossController::class,'GettingBill']);
Route::get('/get/we/see/{id}/getting/cable', [BossController::class,'GettingCable']);
Route::get('/get/see/we/looinh/godlydev/see/get/{id}/wemkakw/see/get', [BossController::class,'GetDataPlan']);
Route::get('/get/see/we/bill/checking/getev/see/get/{id}/wemkakw/see/get', [BossController::class,'GetBillPlan']);
Route::get('/get/see/we/cable/checking/getev/see/get/{id}/wemkakw/see/get/they/active', [BossController::class,'GetCablePlan']);
Route::post('/okay/edit/already/data/plan/see/{id}/we/get/see/okay', [BossController::class, 'EditDataPlan']);
Route::post('/okay/edit/bill/plan/see/{id}/we/get/see/gghdghwyu/uniqueokay', [BossController::class, 'EditBillPlan']);
Route::post('/save/details/cable/edit/set/plan/new/get/we/need/{id}/see/save/they/programmer', [BossController::class, 'EditCablePlan']);
Route::post('/get/de/pout/inside/bill/get/inside/charges/se/{id}/we/see/long/so/not/get/gona', [BossController::class, 'BillChargeUpdate']);
Route::post('/get/data/delete/plan/godly/dev/{id}/get/delete', [BossController::class, 'DeleteDataPlan']);
Route::post('/get/bill/dev/delete/plan/godly/dev/{id}/get/delete/bill', [BossController::class, 'DeleteBillPlan']);
Route::post('/get/cable/dev/delete/plan/godly/dev/{id}/get/delete/cable', [BossController::class, 'DeleteCablePlan']);
Route::get('/check/whether/get/{id}/lock/serve/get/buy/server/anyhow', [BossController::class, 'OtherServices']);
Route::post('/whether/submit/data/locking/lock/they/they/{id}/making/it/vtu/code/get', [BossController::class,'SetOtherServices']);
Route::get('/angry/god/run/am/get/see/get/{id}/go/dey/see/jajhjhsuiu', [BossController::class,'BillChargeGet']);
Route::get('/network/{selectedNetwork}/getting/yeah', [ActionController::class,'GonData']);
Route::get('/getting/plan/{planType}/get/{network}/see/{id}/ok/gdev', [ActionController::class,'KilluaData']);
Route::get('/get/see/okay/{id}/get/ok/get/url/set', [BossController::class,'GetUrl']);
Route::post('/save/web/url/see/{id}/admin/size/weburl/go', [ActionController::class,'HunterSetWeb']);
Route::get('/getting/data/see/okay/dedev/{id}/see/okay/let/us/move', [BossController::class,'GetDE']);
Route::post('/put/web/url/edit/get/de/se/{id}/we/see', [ActionController::class,'MasterG']);
Route::get('/get/see/get/{id}/go/dey/see', [BossController::class,'GetGcoder']);
Route::get('/hsjhuuiweui/etriece/dat/msorg/{id}/keile/se/set', [BossController::class,'GetMs']);
Route::get('/get/other/site/get/see/okay/{id}/get/ok/gdev/sitii/get/url/set', [BossController::class,'GetOther']);
Route::get('/get/get/other/me/okay/gdev/okay/{id}/get/ok/gdev/datasel/url/set', [BossController::class,'GetDataSel']);
Route::get('/gdev/forbill/reandom/okay/{id}/get/ok/gdev/datasel/url/set', [BossController::class,'GetBillSel']);
Route::get('/gdev/see/boy/nice/oone/reandom/okay/{id}/get/ok/gdev/datasel/url/set', [BossController::class,'GetAirtimeSel']);
Route::post('/put/gdev/gcoder/edit/getsee/all/{id}/we/see/ggpis/l/sjhuiqw/jh90/lkas', [ActionController::class,'GridGodly']);
Route::post('/put/msotg/url/token/edit/get/de/se/{id}/we/see/gdev', [ActionController::class,'GridMsorg']);
Route::post('/okay/edit/already/data/get/ghghghjji/ok/low/see/plan/see/{id}/we/get/see/okay', [ActionController::class,'GridDataSel']);
Route::post('/get/jhshhqui/njjsk72/they/see/sfe/edit/get/de/se/{id}/we/get/dee/io/see/gdev', [ActionController::class,'GridOther']);
Route::get('/get/other/virus/beta/shit/see/me/okay/gdev/okay/{id}/get/ok/gdev/sitii/get/url/set', [BossController::class,'GetVirus']);
Route::post('/fget/seegood/boy/data/get/ghghghjji/ok/low/see/plan/see/{id}/we/get/see/okay/dev/make', [ActionController::class,'GridAirtimeSel']);
Route::post('/fget/billchangeinghghjji/ok/low/see/plan/see/{id}/we/get/see/okay/dev/make', [ActionController::class,'GridBillSel']);
Route::post('/get/setvirus/they/see/sfe/edit/get/de/se/{id}/we/get/dee/io/see/gdev', [ActionController::class,'GridVirus']);
Route::post('/submit/data/locking/unlock/see/airtime/lockgdev/{id}/making/it/vtu', [AirController::class,'GridAirtime']);
Route::post('/fget/CABLEjji/ok/low/lan/see/{id}/we/get/see/okay/dev/make', [AirController::class,'GridCable']);
Route::get('/whether/jhhsdjh/get/noujha/get/{id}/reciecve/see/get/kl', [AirController::class,'HunterAirtime']);
Route::get('/get/geth/see/get/{id}/go/dey/see/jajhjhsuiu', [AirController::class,'FindAir']);
Route::post('/get/de/pout/inside/airtime/get/inside/discount/se/{id}/we/see/long/so/not/get/gona', [AirController::class,'SubmitAir']);
Route::get('/network/{selectedNetwork}/getting/yeah/airtime/get', [AirController::class,'GonAvaAir']);
Route::get('/network/{network}/yeah/airtime/{id}/get/tapboy', [AirController::class,'TapAirBoy']);
Route::post('/e/sfe/edit/get/de/se/{id}/we/get/dee/io/see/gdev', [ActionController::class,'PostSpecial']);
Route::get('/get/we/see/{id}/getting/data/get/special', [AirController::class,'AllSpecialPlan']);
Route::post('/get/data/delete/specialy/dev/{id}/get/delete', [ActionController::class,'DelSpecialPlan']);
Route::get('/get/notsame/notbro/special/{id}/wemkakw/see/tapsw', [ActionController::class,'GetSpecialPlan']);
Route::post('/specialdata/plan/see/{id}/we/get/see/okay', [ActionController::class,'EditSpecialPlan']);
Route::get('/network/{godly}/getting/yeah/all/{id}/plans/special', [ActionController::class,'UserSpecialPlan']);
Route::get('/seee/sas/all/fet/get/{id}/get/all/noy/see', [ActionController::class,'BoyGetSpecial']);
Route::post('/special/data/transc/godly/dev/{id}/get/delete', [ActionController::class,'DeleteSpecialPlan']);
Route::get('/get/notsame/notbro/special/{id}/wemkakw/see/tapsw/godlyspecial', [ActionController::class,'TheOneBuy']);
Route::post('/get/submit/gdev/fet/special/see/lad/{id}/ladboy/gsee/girl/get', [ActionController::class,'SuccessPlan']);
Route::post('/get/fail/see/lad/{id}/ladboy/gsee/gboy/get', [ActionController::class,'FailPlan']);
Route::get('/all/fet/get/{id}/get/jjsdjjksdjk/get/see/all/get', [TransController::class,'AllTrans']);
Route::get('/all/fet/get/{id}/get/billboyksdjk/get/see/all/get', [TransController::class,'AllBill']);
Route::get('/all/fet/get/{id}/get/jjs/datak/get/see/all/get', [TransController::class,'AllData']);
Route::get('/all/ertyhghbfry/airtime/get/{id}/get/datak/get/see/all/get', [TransController::class,'AllAirtime']);

Route::get('/all/special/yttyyh/get/boy/frsh/fet/get/{id}/get/jjs/datak/get/see/all/get', [TransController::class,'AllSpecial']);
Route::get('/get/boy/deposit/history/{id}/history', [TransController::class,'AllDeposit']);
Route::get('/all/fet/get/{id}/get/depositdjk/get/see/all/get', [TransController::class,'AllDepoGet']);
Route::post('/get/change/coin/to/naira/{id}/boy/get/{naira}/bet/yui/do/change', [CoinController::class,'GetCoinRate']);
Route::post('/get/change/niata/to/coin/{id}/boy/get/{naira1}/bet/yui/do/change', [CoinController::class,'GetNairaRate']);
Route::get('/get/pa/aapi/{id}/get', [CoinController::class,'Rate']);
Route::post('/get/{id}/info/user/{user}/get/see', [CoinController::class,'FindUser']);
Route::get('/user/all/data/plans/get/bro/{id}/getting/data', [CoinController::class,'AllPlans']);
Route::get('/all/fet/get/{id}/get/retrive/transfaer/infot', [CoinController::class,'GetTransferInfo']);
Route::get('/all/fet/get/{id}/see/tramsfer/table', [CoinController::class,'AllDataTransfer']);
Route::post('/transfer/delete/godly/dev/{id}/get/delete/gethj/jksdjkuiwesakkl/jsj/jsboy', [CoinController::class,'DeleteTransfer']);
Route::post('/they/get/they/bnsdbnbn/getbvsdghhjk/{id}/they/see/find/special/they/nuim', [TransController::class,'Special']);
Route::get('/get/price/{id}/they/set/grren/leaver', [TransController::class,'GetPrice']);
Route::post('/they/bgetdghhjk/{id}/they/see/find/api/they/nuim', [TransController::class,'GetAPI']);
Route::get('/get/pre/gettheujd/release/{id}/get/me/they/lead/see/get/then', [AdminFunctionController::class,'Everything']);
Route::post('/user/get/that/user/dev/theykykkwmc/destard/{id}/get/delete/long/jhjjasj/fert/get', [AdminFunctionController::class,'DeleteUser']);
Route::post('/get/see/we/lo/fecth/user/see/get/{id}/wemkakw/see/get', [AdminFunctionController::class,'GetUser']);
Route::post('/edit/user/get/edy/user/bouy/{id}/father/codedded/{fire}/ssee/get', [AdminFunctionController::class,'EditUser']);
Route::post('/edit/activate/user/bouy/{id}/father/codedded/{fire}/ssee/get', [AdminFunctionController::class,'ActivateUser']);
Route::post('/edit/deactivate/use/getr/bouy/{id}/father/codedded/{fire}/ssee/get', [AdminFunctionController::class,'DeActivateUser']);
Route::post('/edit/banned/use/getr/bouy/{id}/father/codedded/{fire}/ssee/get', [AdminFunctionController::class,'BanUser']);
Route::post('/credit/debit/users/{id}/get/me/ther/defr/lowega/yhr', [AdminFunctionController::class,'CreditDebit']);
Route::get('/get/we/see/block/get/{id}/getting/data/boy', [AdminFunctionController::class,'Block']);
Route::post('/get/finmessage/{id}/welcoem/message', [AdminFunctionController::class,'Notif']);
Route::get('/get/finding/welcome/message/{id}/welcoem/message', [AdminFunctionController::class,'ReturnMessage']);
Route::post('/get/data/nmhjkuil/delete/{number}/plan/godly/dev/{id}/get/delete/ther/merat', [AdminFunctionController::class,'Unblock']);
Route::post('/put/blocked/number/to/see/{number}/moving/to/get/stuff/u/know/we/{id}', [AdminFunctionController::class,'TrueBlock']);
Route::get('/calculating/godly/bou/{id}/purchasestuff/get', [ActionController::class,'UserDataBuy']);
Route::get('/get/otp/for/get/see/{id}/cghnage/password/control/reset/se/reset', [ActionController::class,'PasswordChange']);
Route::post('/ay/they/get/otp/boy/the/gdeveloper/pass/word/ghehtyew/Master', [ActionController::class,'ResetPin']);
Route::get('/{id}/wemkakw/getTransData', [TransController::class,'GetData']);
Route::get('/{id}/wemkakw/getTransAirtime', [TransController::class,'GetAirtime']);
Route::get('/{id}/wemkakw/getTransfer', [TransController::class,'GetTransfer']);
Route::get('/{id}/wemkakw/getSpecilaData', [TransController::class,'GetSpecial']);
Route::get('/{id}/wemkakw/getDepositData', [TransController::class,'GetDeposit']);
Route::get('/{id}/wemkakw/getBillData', [TransController::class,'GetBill']);
Route::get('/get/disco/plan/{id}/get/see/boy/dev/i/need/sabi', [TransController::class,'GetBillPlan']);
Route::get('/get/all/set/buy/see/{id}/see/get', [TransController::class,'GetSetting']);
Route::post('/get/user/account', [TransController::class,'FindAcount']);
Route::post('/get/user/save/account/get/boy', [TransController::class,'SaveAccount']);
Route::get('/ret/request/sdjkdjjksdjkewwekl/get/{id}/see/request/jksdjk/weioewi', [SelectController::class,'GetRequest']);
Route::get('/the/one/looking/for/{id}/theyone/fetch/select/cable/see', [SelectController::class,'CableSelect']);
Route::get('/they/set/jkwjwejjkjkc212djkejk232k32kjfk/{id}/they/set/get', [SelectController::class,'WalletData']);
Route::get('/they/set/jc212/gethj/jkjkjkjksd/2k32kjfk/{id}/they/set/get/see', [SelectController::class,'FetchDollar']);
Route::post('/get/submit/keys/{id}/they/see/wallet/keys/setG', [BossController::class,'SetWallet']);
Route::post('/get/serbbnsd/setcryptorate/they/see/sfe/edit/get/de/se/{id}/we/get/dee/io/see/gdev', [BossController::class,'SetDollar']);
Route::get('/get/crpyto/price/test', [SelectController::class,'CoinGecko']);
Route::get('/retrieve/wallet/setsteal/they/set/they/{id}/get/file/they/therefore', [SelectController::class,'FetchCrypto']);
Route::post('/they/sell/setstuff/they/setr/{id}/move/the/they/say/get/see', [CoinController::class,'SubmitCrypto']);
Route::get('/select/new/url/to/cryto/release/{id}/get/me/they/lead/see/get/then', [AdminFunctionController::class,'AllCrypto']);
Route::post('/sattus/getthetrans/file/we/lo/fecth/user/see/get/{id}/wemkakw/see/get', [AdminFunctionController::class,'FetchCrpyto']);
Route::post('/edit/get/see/werthe/bouy/{id}/father/codedded/{transid}/ssee/get', [AdminFunctionController::class,'ActivateCrpyto']);
Route::post('/get/set/see/go/in/see/me/{id}/they/get/set/finding/feed/deactivaye', [AdminFunctionController::class,'DeactivateMe']);
Route::post('/get/set/ban/go/in/see/me/{id}/they/get/set/finding/feed/process', [AdminFunctionController::class,'FailedCrypto']);
Route::post('/edit/crypto/get/edy/user/bouy/{id}/edit/hamster/codedded/{transid}/ssee/get', [AdminFunctionController::class,'EditTransCrypto']);
Route::post('/user/get/that/user/crypto/theykykkwmc/destard/{id}/get/delete/long/gpdly_boy/fert/get', [AdminFunctionController::class,'DeleteCrypto']);
Route::post('/the/one/looklklklklklklkkin/setcable/for/{id}/theyone/fetch/select/cable/see', [SelectController::class,'CableSelectUser']);
Route::post('/the/one/lookin/setcable/for/{id}/theyone/fetch/{cable}/select/cable/see', [SelectController::class,'GetAllTv']);
Route::post('/get/left/see/get/they/see/{id}/see/get/good/see/me/calculate', [TransController::class, 'TransGet']);
Route::get('/fetch/data/plans/godly_dev/see', [TransController::class, 'AllGFront']);
Route::get('/we/set/trans/message/{id}/see/starboy', [TransController::class, 'RecentShii']);






Route::post('/transfer/coin/users', [CoinController::class,'TransferCoin']);
Route::post('/covert/naira/coin', [CoinController::class,'ConvertToCoin']);
Route::post('/covert/coin/naira', [CoinController::class,'ConvertToNaira']);
Route::post('/data', [PurchaseData::class, 'BuyData']);
Route::post('/topup', [PurchaseAirtime::class, 'BuyAirtime']);
Route::post('/special', [Special::class, 'Special']);
Route::post('/bill', [PurchaseBill::class, 'GodlyBill']);
Route::post('/buy/cable', [PurchaseTv::class, 'PurchaseTvG']);

//am an app dev
Route::post('/login/app/boy/set' , [G::class ,'Login']);
Route::post('/they/app/they/register' , [G::class , 'RegisterG']);
Route::post('/{id}/get/data/recipet' , [G::class , 'GetData']);
Route::post('/{id}/get/airtime/recipet' , [G::class , 'GetAirtime']);
Route::post('/{id}/get/coin/recipet' , [G::class , 'GetCoin']);
Route::get('/network/{network}/getting/yeah/airtime' , [G::class , 'AirtimePlans']);
Route::get('/network/{network}/yeah/airtime/settounique/{id}/get/tapboy' , [G::class , 'AirtimeDiscount']);
Route::get('/get/pa/aapi/{id}/gete/app/one/coin' , [G::class , 'Rate']);
Route::get('/get/pa/aapi/{id}/selct/users/fecthing/{user}/get/see' , [G::class , 'FindUserApp']);
Route::get('/get/disco/plan/{id}/get/see/boy/app/dev/i/need/tv/boy' , [G::class , 'GetBillPlan']);


//fund naira by G
Route::post('/pay/to/paystack/see/it/to/move/jsjkjajk/{id}/we/get/secure',[PayController::class,'FundPaystack']);
Route::get('/callback/paystack', [PayController::class, 'PaystackCallBack']);
Route::get('/check/for/all/banks/{id}/godly-developer', [PayController::class, 'AllBanks']);


//api
Route::post('/user', [GetUser::class, 'GodlyDevNenUser']);
Route::get('/banks/user/gstar/{id}/secure/me2345/here', [EditBanks::class, 'GetBanks']);

Route::get('/all/admin/airtime/get/{id}/get/datak/get/see/all/get', [TransController::class,'AllAdminAirtime']);
Route::get('/all/admin/fet/get/{id}/get/jjs/datak/get/see/all/get', [TransController::class,'AllAdminData']);
Route::get('/all/fet/get/{id}/get/alltrans/get/see/all/get', [TransController::class,'AllAdminTrans']);
Route::get('/all/fet/admin/get/{id}/get/depositdjk/get/see/all/get', [TransController::class,'AllDepositTrans']);
Route::post('/get/sendemail/{id}/flymybro/message', [ActionController::class, 'AllSendEmail']);

<div class="faq-container" ng-app="myApp" ng-controller="MyController">
    <div class="faq-header">
        <h1>សំណួរដែលខាងយើងខ្ញុំជួបប្រទះជាញឹកញាប់ (FAQ)</h1>
        <p>សូមស្វាគមន៍មកកាន់ផ្នែកសំណួរ - យើងខ្ញុំរីករាយនឹងជួយឆ្លើយតបរាល់សំណួររបស់លោកអ្នក</p>
    </div>
    <div class="faq-content">
        <div class="faq-section">
            <h2><i class="fas fa-shopping-cart"></i> សំណួរទាក់ទងនឹងការកុម្ម៉ង់</h2>

            <div class="faq-item" ng-class="{active: activeIndex === 0}">
                <div class="faq-question" ng-click="toggleQwes(0)">
                    <h3>តើធ្វើដូចម្តេចដើម្បីកុម្ម៉ង់ទិញផ្លែឈើ?</h3>
                    <span class="toggle-icon"><i class="fas fa-chevron-down"></i></span>
                </div>
                <div class="faq-answer">
                    <p>លោកអ្នកគ្រាន់តែចូលទៅកាន់ទំព័រ "មុខទំនិញ" ជ្រើសរើសផ្លែឈើដែលលោកអ្នកពេញចិត្ត ចុច "បន្ថែមចូលកន្ត្រក"
                        បន្ទាប់មកចុច "ទូទាត់ប្រាក់" និងបំពេញព័ត៌មានដឹកជញ្ជូន។ យើងខ្ញុំនឹងទាក់ទងទៅលោកអ្នកវិញក្នុងរយៈពេល
                        ២៤ ម៉ោង។</p>
                </div>
            </div>

            <div class="faq-item" ng-class="{active: activeIndex === 1}">
                <div class="faq-question" ng-click="toggleQwes(1)">
                    <h3>តើខ្ញុំអាចលុបចោលការកុម្ម៉ង់បានទេ?</h3>
                    <span class="toggle-icon"><i class="fas fa-chevron-down"></i></span>
                </div>
                <div class="faq-answer">
                    <p>បាទ/ចាស លោកអ្នកអាចលុបចោលការកុម្ម៉ង់បាន ប្រសិនបើការកុម្ម៉ង់នោះមិនទាន់ត្រូវបានដឹកជញ្ជូន។
                        សូមទាក់ទងមកកាន់សេវាកម្មអតិថិជនរបស់យើងខ្ញុំតាមរយៈលេខទូរស័ព្ទ ០១២ ៣៤៥ ៦៧៨ ឬអ៊ីមែល
                        support@fruitstore.com.kh។</p>
                </div>
            </div>

            <div class="faq-item" ng-class="{active: activeIndex === 2}">
                <div class="faq-question" ng-click="toggleQwes(2)">
                    <h3>តើមានចំនួនអប្បបរមានៃការកុម្ម៉ង់ទេ?</h3>
                    <span class="toggle-icon"><i class="fas fa-chevron-down"></i></span>
                </div>
                <div class="faq-answer">
                    <p>ទេ យើងខ្ញុំមិនមានកំណត់ចំនួនអប្បបរមានៃការកុម្ម៉ង់ទេ។
                        លោកអ្នកអាចកុម្ម៉ង់ទិញផ្លែឈើតាមតម្រូវការរបស់លោកអ្នក។</p>
                </div>
            </div>
        </div>

        <div class="faq-section">
            <h2><i class="fas fa-truck"></i> សំណួរទាក់ទងនឹងការដឹកជញ្ជូន</h2>

            <div class="faq-item" ng-class="{active: activeIndex === 3}">
                <div class="faq-question" ng-click="toggleQwes(3)">
                    <h3>តើយើងខ្ញុំដឹកជញ្ជូនក្នុងតំបន់ណាខ្លះ?</h3>
                    <span class="toggle-icon"><i class="fas fa-chevron-down"></i></span>
                </div>
                <div class="faq-answer">
                    <p>យើងខ្ញុំផ្តល់សេវាកម្មដឹកជញ្ជូនគ្រប់ខេត្តក្រុងទាំងអស់ក្នុងប្រទេសកម្ពុជា។ សម្រាប់រាជធានីភ្នំពេញ
                        យើងខ្ញុំមានសេវាកម្មដឹកជញ្ជូនក្នុងថ្ងៃតែមួយ។</p>
                </div>
            </div>

            <div class="faq-item" ng-class="{active: activeIndex === 4}">
                <div class="faq-question" ng-click="toggleQwes(4)">
                    <h3>តើថ្លៃដឹកជញ្ជូនប៉ុន្មាន?</h3>
                    <span class="toggle-icon"><i class="fas fa-chevron-down"></i></span>
                </div>
                <div class="faq-answer">
                    <p>សម្រាប់ការកុម្ម៉ង់លើសពី ៥០,០០០ រៀល
                        យើងខ្ញុំផ្តល់ជូននូវសេវាកម្មដឹកជញ្ជូនឥតគិតថ្លៃក្នុងរាជធានីភ្នំពេញ។ សម្រាប់ខេត្តផ្សេងៗ
                        ថ្លៃដឹកជញ្ជូនចាប់ពី ៥,០០០ រៀល អាស្រ័យលើចម្ងាយ។</p>
                </div>
            </div>

            <div class="faq-item" ng-class="{active: activeIndex === 5}">
                <div class="faq-question" ng-click="toggleQwes(5)">
                    <h3>តើពេលវេលាដឹកជញ្ជូនយូរប៉ុណ្ណា?</h3>
                    <span class="toggle-icon"><i class="fas fa-chevron-down"></i></span>
                </div>
                <div class="faq-answer">
                    <p>ក្នុងរាជធានីភ្នំពេញ៖ ២-៤ ម៉ោង។ ខេត្តជិតៗ៖ ១-២ ថ្ងៃ។ ខេត្តឆ្ងាយៗ៖ ២-៣ ថ្ងៃ។
                        យើងខ្ញុំនឹងជូនដំណឹងជូនលោកអ្នកនៅពេលដែលការដឹកជញ្ជូនកំពុងត្រូវបានអនុវត្ត។</p>
                </div>
            </div>
        </div>

        <div class="faq-section">
            <h2><i class="fas fa-money-bill-wave"></i> សំណួរទាក់ទងនឹងការទូទាត់</h2>
            <div class="faq-item" ng-class="{active: activeIndex === 6}">
                <div class="faq-question" ng-click="toggleQwes(6)">
                    <h3>តើខ្ញុំអាចទូទាត់ប្រាក់តាមវិធីណាខ្លះ?</h3>
                    <span class="toggle-icon"><i class="fas fa-chevron-down"></i></span>
                </div>
                <div class="faq-answer">
                    <p>លោកអ្នកអាចទូទាត់ប្រាក់តាមរយៈ៖<br>• ប្រាក់សុទ្ធនៅពេលទទួលទំនិញ (COD)<br>• ពិភពលោក (Pi Pay)<br>•
                        អេបាក់ (ABA Bank)<br>• ប្រព័ន្ធធនាគារផ្សេងៗទៀត</p>
                </div>
            </div>

            <div class="faq-item" ng-class="{active: activeIndex === 7}">
                <div class="faq-question" ng-click="toggleQwes(7)">
                    <h3>តើការទូទាត់មានសុវត្ថិភាពទេ?</h3>
                    <span class="toggle-icon"><i class="fas fa-chevron-down"></i></span>
                </div>
                <div class="faq-answer">
                    <p>បាទ/ចាស ការទូទាត់ទាំងអស់ត្រូវបានការពារដោយប្រព័ន្ធសុវត្ថិភាព SSL ដែលមានស្តង់ដារអន្តរជាតិ។
                        ព័ត៌មានធនាគាររបស់លោកអ្នកត្រូវបានរក្សាទុកយ៉ាងមានសុវត្ថិភាព។</p>
                </div>
            </div>
        </div>

        <div class="faq-section">
            <h2><i class="fas fa-box"></i> សំណួរទាក់ទងនឹងផលិតផល</h2>

            <div class="faq-item" ng-class="{active: activeIndex === 8}">
                <div class="faq-question" ng-click="toggleQwes(8)">
                    <h3>តើផ្លែឈើមានភាពស្រស់ប៉ុណ្ណា?</h3>
                    <span class="toggle-icon"><i class="fas fa-chevron-down"></i></span>
                </div>
                <div class="faq-answer">
                    <p>ផ្លែឈើទាំងអស់របស់យើងខ្ញុំត្រូវបានបេះថ្មីៗពីចម្ការ និងដឹកជញ្ជូនមកកាន់ហាងក្នុងរយៈពេល ២៤ ម៉ោង។
                        យើងខ្ញុំធានាភាពស្រស់ ១០០%។</p>
                </div>
            </div>

            <div class="faq-item" ng-class="{active: activeIndex === 9}">
                <div class="faq-question" ng-click="toggleQwes(9)">
                    <h3>តើផ្លែឈើមានប្រភពមកពីណា?</h3>
                    <span class="toggle-icon"><i class="fas fa-chevron-down"></i></span>
                </div>
                <div class="faq-answer">
                    <p>ផ្លែឈើរបស់យើងខ្ញុំមានប្រភពពី៖<br>• កសិករក្នុងស្រុក (៦០%)<br>• នាំចូលពីប្រទេសថៃ វៀតណាម (២៥%)<br>•
                        នាំចូលពីប្រទេសជប៉ុន កូរ៉េ (១៥%)</p>
                </div>
            </div>

            <div class="faq-item" ng-class="{active: activeIndex === 10}">
                <div class="faq-question" ng-click="toggleQwes(10)">
                    <h3>តើខ្ញុំអាចសង្គ្រោះផលិតផលបានទេ ប្រសិនបើវាមិនស្រស់?</h3>
                    <span class="toggle-icon"><i class="fas fa-chevron-down"></i></span>
                </div>
                <div class="faq-answer">
                    <p>បាទ/ចាស ប្រសិនបើផ្លែឈើមិនស្រស់តាមការធានា លោកអ្នកអាចសង្គ្រោះវាបានក្នុងរយៈពេល ២៤ ម៉ោង
                        បន្ទាប់ពីទទួលទំនិញ។ យើងខ្ញុំនឹងជូនវិញនូវផលិតផលថ្មី ឬសងប្រាក់វិញ។</p>
                </div>
            </div>
        </div>

        <div class="faq-section">
            <h2><i class="fas fa-headset"></i> សំណួរទាក់ទងនឹងសេវាកម្ម</h2>

            <div class="faq-item" ng-class="{active: activeIndex === 11}">
                <div class="faq-question" ng-click="toggleQwes(11)">
                    <h3>តើខ្ញុំអាចទាក់ទងសេវាកម្មអតិថិជនបានដោយរបៀបណា?</h3>
                    <span class="toggle-icon"><i class="fas fa-chevron-down"></i></span>
                </div>
                <div class="faq-answer">
                    <p>លោកអ្នកអាចទាក់ទងមកកាន់យើងខ្ញុំតាមរយៈ៖<br>• ទូរស័ព្ទ៖ ០១២ ៣៤៥ ៦៧៨<br>• អ៊ីមែល៖
                        support@fruitstore.com.kh<br>• Facebook Messenger៖ Fruit Store Cambodia<br>• ម៉ោងធ្វើការ៖ ៨:០០ -
                        ២០:០០ (រៀងរាល់ថ្ងៃ)</p>
                </div>
            </div>
            <div class="faq-item" ng-class="{active: activeIndex === 12}">
                <div class="faq-question" ng-click="toggleQwes(12)">
                    <h3>តើមានកម្មវិធីស្មោះត្រង់ទេ?</h3>
                    <span class="toggle-icon"><i class="fas fa-chevron-down"></i></span>
                </div>
                <div class="faq-answer">
                    <p>បាទ/ចាស យើងខ្ញុំមានកម្មវិធីស្មោះត្រង់ "Fruit Rewards"
                        ដែលលោកអ្នកនឹងទទួលបានពិន្ទុរាល់ពេលកុម្ម៉ង់ទិញ ហើយអាចប្តូរជាប្រាក់បញ្ចល់ ឬផលិតផលឥតគិតថ្លៃ។</p>
                </div>
            </div>
        </div>
    </div>
    <div class="social-menu">
        <ul>
            <li><a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a><span
                    class="tooltip">Facebook</span>
            </li>
            <li><a href="#" aria-label="Youtube"><i class="fab fa-youtube"></i></a><span class="tooltip">Youtube</span>
            </li>
            <li><a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a><span
                    class="tooltip">Instagram</span></li>
            <li><a href="#" aria-label="Telegram"><i class="fab fa-telegram"></i></a><span
                    class="tooltip">Telegram</span>
            </li>
        </ul>
    </div>
</div>
<script>
    // AngularJS Module and Controller
    var myApp = angular.module('myApp', []);
    myApp.controller('MyController', function ($scope) {
        $scope.activeIndex = null;
        $scope.toggleQwes = function (index) {
            if ($scope.activeIndex === index) {
                $scope.activeIndex = null;
            } else {
                $scope.activeIndex = index;
            }
        };
    });
</script>
<!-- Social Menu -->
<script>
    const buttons = document.querySelectorAll('.social-menu ul li a');
    buttons.forEach(btn => {
        btn.addEventListener('click', function (e) {
            let rect = this.getBoundingClientRect();
            let x = e.clientX - rect.left;
            let y = e.clientY - rect.top;

            let ripple = document.createElement('span');
            ripple.classList.add('ripple');
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';

            this.appendChild(ripple);

            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
</script>
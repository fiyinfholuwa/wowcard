@extends('frontend.app')
@section('title', 'about us')
@section('content')
 <!-- Page Title -->
 <section class="page-title" style="background-image:url({{asset('frontend/images/bg4.jpg')}})">
        <div class="auto-container">
            <div class="content-box">
                <h1>Know About Us</h1>
                <ul class="bread-crumb">
                    <li><a class="home" href="{{url('/')}}"><span class="fa fa-home"></span></a></li>
                    <li>About Us</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- History Section -->
    <section style="background: linear-gradient(to right, #D8BFD8, #FFFFFF);" class="history-section">
        <div class="auto-container">
            <div class="description">

                <div class="row">
                    <div class="col-lg-6"><h4>Emerald Gift Card brand has a slogan of -<span>Freedom to choose your own gift,</span> Our aim is to provide the ultimate choice, convenience and flexibility in gifting through the use of gift cards to individuals whilst we proffer payment solutions to corporate clients through our wide range of corporate cards.
                        We are the first creators of the market leading nationwide multi-store gift card which allows users of our gift cards to shop in the most comprehensive range of retail stores including home brands and leading western world brand names all over the Country (all 36 states).
                        Emerald Card Solutions (ECS) is the company behind the Emerald Gift Card brand</h4>


                        <h3 style="color: #ed6221;">The Features</h3>
                        <ul>
                            <li><span style="color:#ed6221" class="fa fa-credit-card"></span> &nbsp;
                                Offers Chip and PIN security (EMV compliant).
                            </li>
                            <li><span style="color:#ed6221" class="fa fa-credit-card"></span> &nbsp;
                                The Verve Card is Naira Denominated.

                            </li>
                            <li><span style="color:#ed6221" class="fa fa-credit-card"></span> &nbsp;
                                You can request for Dollar Visa or Mastercard.
                            </li>

                            <li><span style="color:#ed6221" class="fa fa-credit-card"></span> &nbsp;
                                Cards can come in standard or custom designs.
                            </li>
                            <li><span style="color:#ed6221" class="fa fa-credit-card"></span> &nbsp;
                                Cards can be co-branded with Verve/Visa/Mastercard

                            </li>
                            <li><span style="color:#ed6221" class="fa fa-credit-card"></span> &nbsp;
                                Flexibility guaranteed as cards are accepted at thousands of stores, all Verve/Visa/MasterCard enabled ATM, POS and local merchant websites.

                            </li>
                            <li><span style="color:#ed6221" class="fa fa-credit-card"></span> &nbsp;
                                Provides instant payment for goods and services.

                            </li>
                            <li><span style="color:#ed6221" class="fa fa-credit-card"></span> &nbsp;
                                Cards are be reloadable.

                            </li>
                            <li><span style="color:#ed6221" class="fa fa-credit-card"></span> &nbsp;
                                Cards have a maximum validity period of 2 years.

                            </li>
                            <li><span style="color:#ed6221" class="fa fa-credit-card"></span> &nbsp;
                                Complete fulfilment service offering delivery direct to the recipient.

                            </li>
                            <li><span style="color:#ed6221" class="fa fa-credit-card"></span> &nbsp;
                                Friendly customer service team available 6 days a week.
                            </li>
                            <li><span style="color:#ed6221" class="fa fa-credit-card"></span> &nbsp;
                                The widest choice for our customers as they will have thousands of retail outlets nationwide and online spending facility.
                            </li>
                            <li><span style="color:#ed6221" class="fa fa-credit-card"></span> &nbsp;
                                Easy to check balance using  the ATM, our balance checker via the App, reloadable service, etc.
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-6">

                        <h3>What we do
                        </h3>
                        <div class="text">
                            <ul>
                                <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                                    Emerald Gift Card - A prepaid multi-store Verve/Visa/Mastercard branded card,
                                    A prepaid gift card that lets consumers buy; what they want, where they want, without carrying cash. Emerald gift cards provide a way to tap into the financial mainstream, serving as an alternative to cash-based transactions. It offers a more convenient alternative to paper gift vouchers; it is safer than cash, and more flexible than single store cards. It comes in a form of a reloadable card that is not linked to an individual’s bank account.
                                    So what’s behind this phenomenon? No surprises here, consumers want the simplicity and convenience that gift cards provide. Gift givers want to stop guessing and give a gift that everyone can appreciate and very importantly unbanked consumers want the benefits of a card.

                                </li>
                                <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                                    A nationwide multi-store branded Verve/Visa/Mastercard gift card that can be used in store, online and at ATM machines.
                                </li>
                                <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                                    They can be purchased & activated online, at selected gift card outlets and at selected partner locations, in shopping malls, through our designated corporate sales representatives, sales agents, website sales and through our call centre.

                                </li>
                               <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                                The cards accepted at all ATM machines where Verve/Visa/ Mastercard are accepted.
                               </li>
                                <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                                    The gift cards are available in a wide range of custom designs such as; Happy Birthday, Congratulations, Thank You, Happy Valentine’s Day, Merry Christmas, New Home, New Baby, Happy Graduation, Barka de Salah, Happy Mother’s / Father’s Day, Happy Easter,  etc.
                                </li>

                                <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                                    Cards can be personalised with names, messages or company slogans
                                </li>
                                <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                                    The corporate cards are also available in a wide range of varieties such as; Office expense, Fuel cards, Payroll cards, Staff appreciation cards, Customer appreciation cards, Cooperative cards, Retail store cards, etc.
                                </li>
                                <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                                    Cards can be Cobranded with company’s logo although minimum card order of 200 applies
                                </li>


                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Funfact Section -->
    <section class="funfacts-section-two style-two" style="background-image: url({{asset('frontend/images/background/bg-12.jpg')}});">
        <div class="auto-container">

            <div class="outer-box">
                <div class="funfact-wrapper row">
                    <!--Column-->
                    <div class="col-lg-6 counter-block-two wow fadeInUp" data-wow-delay="300ms">
                        <div class="inner-box">
                            <div class="count-box">
                                <span class="affix">Our Mission</span>
                            </div>
                            <div class="text">To creatively offer a wide range of payment cards that meets the needs of individuals and businesses which will in turn; encourage the use electronic payments, promote financial inclusion and further reduce the risk of carrying cash to the benefit of all Nigerians.</div>
                        </div>
                        <div style="margin-top: 40px;" class="inner-box">
                            <div class="count-box">
                                <span class="affix">Our Vision</span>
                            </div>
                            <div class="text">To be the leading provider of gift and corporate cards in Nigeria.</div>
                        </div>
                    </div>
                    <!--Column-->
                    <div class="col-lg-6 counter-block-two wow fadeInUp" data-wow-delay="600ms">
                        <div  class="inner-box">
                            <div class="count-box">
                                <span class="affix">Benefits</span>
                            </div>
                            <div class="text">
                                <ul>
                                    <li><span style="color:#ed6221" class="fa fa-check"></span> &nbsp;
                                        Takes away the need to carry cash around.

                                    </li>
                                    <li><span style="color:#ed6221" class="fa fa-check"></span> &nbsp;
                                        The recipient of the gift card will have a seemingly endless variety of stores to spend their gift card as card can be used anywhere verve is accepted.
                                    </li>
                                    <li><span style="color:#ed6221" class="fa fa-check"></span> &nbsp;
                                        You don’t have to worry about picking the right gift for the recipient, likewise the recipient of the card will have the freedom to buy the gift of their choice.
                                    </li>
                                    <li><span style="color:#ed6221" class="fa fa-check"></span> &nbsp;
                                        Increased convenience - saving time and costs associated with looking for the perfect gift for a friend.

                                    </li>
                                    <li><span style="color:#ed6221" class="fa fa-check"></span> &nbsp;
                                        Enables online shopping without the fear of your bank account being targeted by online fraudsters i.e. risk is limited to the amount on the card.
                                    </li>
                                    <li><span style="color:#ed6221" class="fa fa-check"></span> &nbsp;
                                        Access to ATMs nationwide for pin change.

                                    </li>
                                    <li><span style="color:#ed6221" class="fa fa-check"></span> &nbsp;
                                        If lost or stolen, cards can be blocked and replaced when registered.
                                    </li>
                                    <li><span style="color:#ed6221" class="fa fa-check"></span> &nbsp;
                                        No hidden costs – all costs are disclosed upfront to the customer.

                                    </li>
                                    <li><span style="color:#ed6221" class="fa fa-check"></span> &nbsp;
                                        No monthly maintenance costs or charges for non-usage of card.

                                    </li>
                                    <li><span style="color:#ed6221" class="fa fa-check"></span> &nbsp;
                                        Guaranteed rewards / discounts and offers via our rewards / loyalty scheme.
                                    </li>
                                    <li><span style="color:#ed6221" class="fa fa-check"></span> &nbsp;
                                        1st class customer services - dedicated staff for order processing and customer care handling.
                                    </li>
                                    <li><span style="color:#ed6221" class="fa fa-check"></span> &nbsp;
                                        Occasion-specific options available .
                                    </li>
                                    <li><span style="color:#ed6221" class="fa fa-check"></span> &nbsp;
                                        Flexible and easy registration and card activation.
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section style="background: linear-gradient(to right, #D8BFD8, lightsalmon, #FFFFFF);" class="whychoose-us-section">
        <div class="auto-container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="sec-title">
                        <h1>Our Core Values – (SPICE)</h1>
                        <div class="text"></div>
                    </div>

                   <ul>
                    <li><strong>Service</strong>
                        We believe that you can’t live a successful life unless you serve others to the best of your ability and treat each person with the same love, respect, kindness and courtesy that you’d expect when somebody serves you.

                    </li>
                    <li><strong>Persistence</strong>
                        A person only fails if they decide to give up. But a person who persists and has the resilience to bounce back when the going gets tough is a person of courage, character and purpose. We believe that persistence is one of the most important ingredients needed in helping to turn your life work and this organisation into a masterpiece.
                    </li>
                    <li><strong>Integrity</strong> A person of integrity is one who practises and speaks the truth at all times. Integrity means you keep the promises you make; which include the promises that you make to yourself and the promises you make to the customers.</li>
                    <li><strong>Creativity</strong> Creativity they say is the act of turning new and imaginative ideas into reality. We will always strive to remain creative by generating fresh solutions and creating new products, processes and services for the changing market. </li>
                    <li><strong>Excellence</strong> We will ensure we build the highest degree of quality into everything we do.</li>
                   </ul>
                    <div class="link-btn"><a href="{{url('/contact')}}" class="theme-btn btn-style-one"><span>Let's Start</span></a></div>
                </div>
                <div class="col-lg-6">
                    <div class="image-block">
                        <img src="{{asset('frontend/images/d/Expense.png')}}" alt="">
                        <div class="contact-info-two">
                            <h5>You want to know about us</h5>
                            <div class="icon-box"><span class="flaticon-phone-1"></span></div>
                            <div class="phone-number"><a href="tel:+2348084719407">08084719407</a></div>
                        </div>
                        <div>
                            <video poster="{{asset('frontend/images/c/Travel Allowance.png')}}" height="200px" width="300px" src="{{asset('frontend/images/video1.mp4')}}" autoplay controls></video>
                        </div>
                        <div class="logo-box">
                            <div class="image wow zoomIn" data-wow-delay="500ms"><img src="{{asset('frontend/images/logo.png')}}" alt=""></div>
                    </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="whychoose-us-section1">
        <h1 class="text-center" style="color:#ed6221; padding: 30px 1;">Emerald Products</h1>
        <div class="auto-container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="sec-title">
                        <h3>Emerald Gift Cards </h3>
                        <div class="text">
                            Emerald Gift Card is a prepaid payment card issued in partnership with Verve, Nigeria. Emerald Gift Card is available to customers instantly to cater to all their various payment needs. It is denominated in Naira.

                        </div>
                        <div class="text">
                            It is accepted nationwide as a means of payment for goods and services at thousands of locations and numerous ATMs around the country. The Emerald Gift Card is not linked to your current or savings account, the funds on your card sits in virtual account with all card transactions directed online real-time to this virtual account. The transactions you carry out are limited to whatever amount you have pre-loaded on the card. Emerald Gift Card comes beautifully packaged and can be used for payments anywhere a POS is available, online and for other non cash transactions at the ATM.
                        </div>
                    </div>

                   <ul>
                    <h6>Benefits</h6>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                         Acceptance for Payment – The Emerald Gift Card can be used to pay for goods and services at thousands of merchant locations nationwide (restaurants, hotels, leisure centres, supermarkets, etc) all over the country.
                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        No charges for Online or POS Terminal Transactions
                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        It is a reloadable so you can use it over and over again.
                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Your card is not connected to any of your bank accounts so the amount of your card will not affect the balance on your normal current or savings account.
                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Specific discounts and privileges are available at local merchant outlets in Nigeria via our rewards programme.
                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Social Responsibility - By using the Emerald Gift Card which embraces the cashless policy and promotes the use of electronic payments, you are being socially responsible and doing your community and nation a service.
                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        You are able to give your friends, family and loved ones a gift of choice! A gift they will truly appreciate. Think about it, who doesn’t want more money.
                    </li>

                   </ul>
                    <div class="link-btn"><a href="{{ config('app.appstore_url') }}" target="_blank" rel="noopener" class="theme-btn btn-style-one"><span>Buy Card</span></a></div>
                </div>
                <div class="col-lg-6">
                    <div style="margin-top: 150px;" class="image-block">
                        <img src="{{asset('frontend/images/d/Staff Appreciation.png')}}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section style="    background: linear-gradient(to right, #D8BFD8,  #FFFFFF); /* Adjust the gradient direction and colors as needed */
" class="whychoose-us-section">
        <!-- <h1 class="text-center" style="color:#ed6221; padding: 30px 1;">Emerald Products</h1> -->
        <div class="auto-container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="sec-title">
                        <h3>Emerald Payroll Card </h3>
                        <div class="text">
                            Emerald Payroll Card is a prepaid Naira denominated card issued in partnership with Verve Nigeria. It is denominated in Naira, cash enabled so ATM withdrawals are allowed on this card can be used for payments online and anywhere a POS is available.  The Emerald Payroll Card like other prepaid cards is linked to a virtual account, with all card transactions directed online real-time to a virtual account.
                            The Emerald Payroll Card provides corporate organizations with a more effective way of streamlining processes associated with salary payments to their casual/temporary workers. It provides a faster and safer way for casual staff to receive their wages /salaries. This is also very suitable to organizations that have a high number of temporary / casual workers and do not want to be saddled with the responsibility of opening banks accounts for all these workers as they come and go every month.

                        </div>
                    </div>

                   <ul>
                    <h6>Benefits</h6>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Access to cash - gives the beneficiary 24-hour access to their salary / funds from all ATMs in Nigeria.
                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Acceptance for payment - The Emerald Payroll Card can be used to pay for goods and services at Point of Sale (POS) terminals and thousands of  locations nationwide (restaurants, hotels, leisure centres, supermarkets, etc) all over the country.

                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Saves management time - It provides a more effective way of streamlining the payment processes associated with salary payments to casual/temporary workers.
                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Personalisation – The company name and cardholder name can be printed on the card.
                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Corporate Social Responsibility – By embracing the Emerald payroll card, you are support the CBN’s cashless policy because your staff are indirectly encouraged to use the Automated Teller Machines rather than collecting and carrying around cash payments. Your staff will also be exposed to the option of using electronic means of payments such as POS transactions.

                    </li>


                   </ul>
                    <div class="link-btn"><a href="{{ config('app.appstore_url') }}" target="_blank" rel="noopener" class="theme-btn btn-style-one"><span>Buy Card</span></a></div>
                </div>
                <div class="col-lg-6">
                    <div style="margin-top: 150px;" class="image-block">
                        <img src="{{asset('frontend/images/d/Payroll2.png')}}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="whychoose-us-section1">
        <!-- <h1 class="text-center" style="color:#ed6221; padding: 30px 1;">Emerald Products</h1> -->
        <div class="auto-container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="sec-title">
                        <h3>Emerald Office Expense Cards </h3>
                        <div class="text">
                            Emerald Office Expense Card is a prepaid Naira denominated card for corporate organizations issued in partnership with Verve Nigeria. It is linked to a virtual account, with all card transactions directed online real-time to this virtual account.
                            The Emerald Office Expense Cards provides a faster and safer way for company administrative staff to pay for office expenses such as stationeries, groceries, cleaning supplies and other petty cash needs. This is very suitable to organizations that currently handle a lot of petty cash in various departments within the organisation. Each team/department can now have a set amount put on their office expense card for them to use when the needs arises.  This way your staff will not be saddled with the administrative issue of mishandling of cash or irregularities of expense claims from other colleagues.
                            By using the Emerald Office Expense Card, your admin staff will not need to handle cash. The prefunded Emerald Office Expense Card will be used for payment at the various stores and the receipt issued at the store will simply be submitted to management for reconciliation. Even if the receipt is missing or lost you will be able to track all the transaction done on the card from the monthly statement you’ll receive from us.  Organizations will, no doubt have greater control of their office expenses by effectively managing costs associated with office purchases.


                        </div>
                    </div>

                   <ul>
                    <h6>Benefits</h6>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Prevents Cash Theft – ATM / Cash withdrawals are not allowed with this card. It is mainly to be used for POS type of payments at various stores.

                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Easy Reconciliation - Statement showing transactions for any particular period can be issue to our customers on request.


                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Prevents Petty Theft – as no cash in involved

                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Saves Management Time – since the process of making small office purchases is now streamlined
                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Greater Control - Organizations can now effectively manage their release of petty cash expenses by effectively managing costs associated with small or impromptu office purchases.


                    </li>


                   </ul>
                    <div class="link-btn"><a href="{{ config('app.appstore_url') }}" target="_blank" rel="noopener" class="theme-btn btn-style-one"><span>Buy Card</span></a></div>
                </div>
                <div class="col-lg-6">
                    <div style="margin-top: 150px;" class="image-block">
                        <img src="{{asset('frontend/images/d/Expense.png')}}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section style="background: linear-gradient(to left, lightsalmon, #FFFFFF);" class="whychoose-us-section">
        <!-- <h1 class="text-center" style="color:#ed6221; padding: 30px 1;">Emerald Products</h1> -->
        <div class="auto-container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="sec-title">
                        <h3>Emerald Fuel Cards  </h3>
                        <div class="text">
                            Emerald Fuel Card is a prepaid Naira denominated card for corporate organizations issued in partnership with Verve Nigeria. It is linked to a virtual account, with all card transactions directed online real-time to this virtual account.
                            The Emerald Fuel Cards provides a faster and safer way for company drivers to pay for fuel bought for company vehicles. This is very suitable to organizations that have staff buses and vehicles and do not want to be saddled with the administrative issue of mishandling of cash or irregularities of expense claims from drivers of those vehicles.
                            By using the Emerald Fuel Card, the drivers of company vehicles will not need to handle cash. The prefunded Emerald Fuel Card will be used for payment at the various petrol stations and the receipt issued at the petrol station will simply be submitted to management for reconciliation. Organizations will, no doubt have greater control of their fleet expenses by effectively managing costs associated with fuel purchase.

                        </div>
                    </div>

                   <ul>
                    <h6>Benefits</h6>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Prevents Cash Theft – ATM / Cash withdrawals are not allowed with this card. It is mainly to be used for POS type of payments at the petrol station. Petty theft is completely eliminated as no cash is involved.

                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Acceptance for Payment - It is designed for purchase of Fuel at filling stations in Nigeria.
                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Easy Reconciliation - Statement showing transactions for any particular period can be issue to our customers on request.

                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Prevents Petty Theft – as no cash in involved.
                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Saves Management Time – since the process of fuel buying is now streamlined
                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Greater Control - Organizations can now effectively manage their fleet expenses by effectively managing costs associated with fuel purchase.
                    </li>


                   </ul>
                    <div class="link-btn"><a href="{{ config('app.appstore_url') }}" target="_blank" rel="noopener" class="theme-btn btn-style-one"><span>Buy Card</span></a></div>
                </div>
                <div class="col-lg-6">
                    <div style="margin-top: 150px;" class="image-block">
                        <img src="{{asset('frontend/images/d/Fuel2.png')}}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="whychoose-us-section1">
        <!-- <h1 class="text-center" style="color:#ed6221; padding: 30px 1;">Emerald Products</h1> -->
        <div class="auto-container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="sec-title">
                        <h3>Emerald Staff  Incentive Cards
                        </h3>
                        <div class="text">
                            Gift cards are a cornerstone of most corporate incentives and reward programs. Many organizations incentivise their staff when they have a special occasion or when they have performed exceptionally well e.g. Employee of the Month/ Year, Sales Person of the Month, etc. Your organisation can now present an incentive that staff will really appreciate because of the choice it gives them to actually purchase their own gift. When staff members are given gifts they already have or gifts they don’t really need, they are not really motivated to perform better next time.
                            It is also almost impossible for a manager or the HR personnel in charge of incentives to really know the sort of gift a particular staff will appreciate, therefore this saves your management the time it takes to plan on the right type of incentive to get that high performing employee.  Organizations can now give an individual or even a team or department an incentive they will really appreciate because they have the ‘choice’ to determine what they want to buy for themselves.

                        </div>
                    </div>

                    <div class="link-btn"><a href="{{ config('app.appstore_url') }}" target="_blank" rel="noopener" class="theme-btn btn-style-one"><span>Buy Card</span></a></div>
                </div>
                <div class="col-lg-6">
                    <div style="margin-top: 100px;" class="image-block">
                        <img src="{{asset('frontend/images/d/Staff Appreciation.png')}}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section style="background: linear-gradient(to right, #D8BFD8,  #FAE6FA, #FFFFFF);" class="whychoose-us-section">
        <!-- <h1 class="text-center" style="color:#ed6221; padding: 30px 1;">Emerald Products</h1> -->
        <div class="auto-container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="sec-title">
                        <h3>Emerald Customer Appreciation Cards</h3>
                        <div class="text">
                            Gift cards are also a cornerstone for client/customer appreciation programs. Organizations can say thank you to individuals or corporate clients by giving them a gift card. Traditionally, most organizations tend to say thank you to customers for their patronage at the end of the year / during the Christmas holidays. This is an ideal time to give your customers an Emerald Co-branded gift card which has your company logo and name or website proudly printed on it.
                            The beauty of the co-branded gift card is that it serves as a mini-billboard for your organisation in that when recipients use their card, other potential customers are exposed to your brand. These mini billboards can also communication a wealth of information, drive traffic to your website and perhaps even influence customer spending behaviours towards your business.
                        </div>
                    </div>

                   <ul>
                    <h6>Benefits</h6>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Free Advertising for organisation – Your Co-branded Gift Card gift cards serves as a mini bill board which will attract more customers to your organisation.

                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Sustainability -You can boast of a gift that can be used over and over again. Your organisation can be certain that they have given a gift that the customer or staff will not just consume on a one-off basis but a gift they will use several other times until its validity expires.
                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Portable – You can be rest assured that the gift you have given a customer or staff will be carried about everywhere they go with no hassle.

                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Encourages Repeat Business – Each time a customer goes shopping with the gift card you have given them, they are constantly being reminded about your business.
                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Encourages Staff  Performance– When other members of staff see the type of reward given to a colleague that has performed well, they are motivated to put in extra effort so they can have such reward. We all know everybody wants more money.

                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        Acceptance for Payment – Your Co-branded Gift Card can be used to pay for goods and services at thousands of merchant locations nationwide (restaurants, hotels, leisure centres, supermarkets, etc) all over the country.

                    </li>
                    <li><span style="color:#ed6221" class="fa fa-list"></span> &nbsp;
                        No charges for Online or POS Terminal Transactions

                    </li>


                   </ul>
                    <div class="link-btn"><a href="{{ config('app.appstore_url') }}" target="_blank" rel="noopener" class="theme-btn btn-style-one"><span>Buy Card</span></a></div>
                </div>
                <div class="col-lg-6">
                    <div style="margin-top: 150px;" class="image-block">
                        <img src="{{asset('frontend/images/c/Just for You.png')}}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section
@endsection

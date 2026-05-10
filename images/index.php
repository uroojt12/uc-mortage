
    <!-- =========================banner=================== -->
    <main>
        <section class="banner" style="background-image: url(<?= !empty($site_content['image1']) ? get_site_image_src("images/", $site_content['image1']) : base_url('assets/images/no-image.svg') ?>);" >
            <div class="contain">
                <div class="flex">
                    <div class="col1">
                        <div class="inner">
                            <div class="sec-head">
                                <h1><?= $site_content['banner_heading'] ?></h1>
                                <!-- <h1>Fire Sprinklers &amp; Protection For Life</h1> -->
                            </div>
                            <div class="sec-cntnt">
                            <?= $site_content['banner_detail'] ?>
                            </div>
                            <div class="cta">
                                <a href="<?= $site_content['banner_link_url'] ?>" class="webBtn colorBtn"><?= $site_content['banner_link_text'] ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-footer klb"></div>
        </section>
        <!-- ======sec_sol==== -->
        <section id="sec_sol">
            <div class="contain">
                <div class="flex">
                    <div class="col col1">
                        <div class="inner">
                            <!-- <h2>Delivering <strong>Solutions For</strong> Today’s Labor Shortages</h2>
                            <p>United City Partners helps employers and foreign workers take advantage of the EB-3 visa
                                program by bringing workers in low-demand positions such as cleaning, logistics,
                                manufacturing, hospitality, and food and beverage services to live and work in the US. </p> -->

                                <?= $site_content['sec1_txt2'] ?>
                        </div>
                    </div>
                    <div class="col col2">
                        <div class="image">
                            <div class="pic">
                                <img src="<?= get_site_image_src("images/", $site_content['image2']) ?>" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex">
                    <div class="col col1">
                        <div class="inner">
                            <!-- <h2>What Is The <strong>EB-3</strong> Visa Program?</h2>
                            <p>The EB-3 visa gives foreign workers a path to permanent residency with a promise of long-term
                                work commitment with a US employer.</p>
                            <ul class="list-me">
                                <li>The worker receives a green card and can live and work in the US with their family. </li>
                                <li>Residency is renewable for up to 10 years.</li>
                                <li>After 5 years, the worker can apply for US citizenship.</li>
                            </ul> -->
                            <?= $site_content['sec1_txt3'] ?>

                            <div class="cta">
                                <a href="<?= $site_content['section1_link_url'] ?>" class="webBtn colorBtn"><?= $site_content['section1_link_text'] ?></a>
                            </div>
                        </div>
                    </div>
                    <div class="col col2">
                        <div class="image">
                            <div class="pic">
                                <img src="<?= get_site_image_src("images/", $site_content['image3']) ?>" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========sec_faq======= -->
        <!-- <section id="sec_faq">
            <div class="contain">
                <div class="sec_heading">
                    <div class="sub-title">
                        <h6>Frequently Asked Questions</h6>
                    </div>
                    <h2>We’re here to answer all your questions</h2>
                </div>
                <div class="colr">
                    <div class="faqLst">
                        <div class="faqBlk active">
                            <h5>How does Lexical work?</h5>
                            <div class="txt">
                                <p>Once you know which style and length you'd like to start with, click the 'Add To Cart' button of your selection. You will then be directed to our payment processing page to use Paypal, Visa, Mastercard, or American Express. After purchase you will be asked to download.
                                </p>
                            </div>
                        </div>
                        <div class="faqBlk">
                            <h5>How can I know the data is correct?</h5>
                            <div class="txt">
                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloribus, sit quas. Nam minus, ea cupiditate officia nemo, cum dolore magni nihil excepturi eveniet omnis? Accusantium eum inventore dignissimos nulla nesciunt.</p>
                            </div>
                        </div>
                        <div class="faqBlk">
                            <h5>How to get support about data theft threat?</h5>
                            <div class="txt">
                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloribus, sit quas. Nam minus, ea cupiditate officia nemo, cum dolore magni nihil excepturi eveniet omnis? Accusantium eum inventore dignissimos nulla nesciunt.</p>
                            </div>
                        </div>
                        <div class="faqBlk">
                            <h5>How can we assure data security?</h5>
                            <div class="txt">
                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloribus, sit quas. Nam minus, ea cupiditate officia nemo, cum dolore magni nihil excepturi eveniet omnis? Accusantium eum inventore dignissimos nulla nesciunt.</p>
                            </div>
                        </div>
                        <div class="faqBlk">
                            <h5>Is creating an account free of cost?</h5>
                            <div class="txt">
                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloribus, sit quas. Nam minus, ea cupiditate officia nemo, cum dolore magni nihil excepturi eveniet omnis? Accusantium eum inventore dignissimos nulla nesciunt.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
<?php if(!empty($employers)): ?>
        <!-- =======testimonials======== -->
        <section id="testimonials">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
                <path class="elementor-shape-fill" d="M421.9,6.5c22.6-2.5,51.5,0.4,75.5,5.3c23.6,4.9,70.9,23.5,100.5,35.7c75.8,32.2,133.7,44.5,192.6,49.7
	                c23.6,2.1,48.7,3.5,103.4-2.5c54.7-6,106.2-25.6,106.2-25.6V0H0v30.3c0,0,72,32.6,158.4,30.5c39.2-0.7,92.8-6.7,134-22.4
	                c21.2-8.1,52.2-18.2,79.7-24.2C399.3,7.9,411.6,7.5,421.9,6.5z"></path>
            </svg>
            <div class="contain">
                <div class="sec_heading">
                    <!-- <h2>Meet some of our <strong>Employers</strong>.</h2> -->
                    <?= $site_content['section2_detail'] ?>
                </div>
                <div class="owl-carousel testi-carousel">

                <?php foreach($employers as $employ): ?>

                    <div class="item">
                        <div class="flex">
                            <div class="col col1">
                                <div class="image">
                                    <img src="<?= get_site_image_src('employers', $employ->image, 'thumb_', true) ?>" alt="<?= $employ->name ?>">
                                </div>
                            </div>
                            <div class="col col2">
                                <div class="inner">
                                    <div class="quote">
                                        <img src="<?= base_url() ?>assets/images/quote.png" alt="">
                                    </div>
                                    <div class="content">
                                        <?= $employ->detail ?>
                                    </div>
                                    <!-- <div class="quote-2">
                                        <img src="<?= base_url() ?>assets/images/quotation.png" alt="">
                                    </div> -->
                                    <div class="name">
                                        <h5><?= $employ->name ?></h5>
                                        <p><?= $employ->designation ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php endforeach; ?>
                    
                   
                </div>
            </div>
        </section>

        <?php endif; ?>

        <!-- =================== -->

        <?php if(!empty($jobs)): ?>

        <section id="sec_job" class="bg_shape">
            <div class="contain">
                <div class="sec_heading text-center">
                    <h2>
                        <!-- <p>Available <strong>Jobs</strong></p> -->
                        <?= $site_content['section3_heading'] ?>
                    </h2>
                </div>
                <div class="sec_content">
                <?= $site_content['section3_detail'] ?>
                </div>
                <div class="experience_job_lst">
                    <div class="job_outer">
                    <?php foreach($jobs as $job): ?>
                        <div class="job_inner">
                            <div class="flex">
                                <a class="img_icon" href="javascript:void(0)">
                                    <img alt="Error While Loading Image" src="<?= get_site_image_src('jobs', $job->image, 'thumb_', false) ?>">
                                </a>
                                <div class="cntnt">
                                    <h5 style="cursor: pointer;"><?= $job->title  ?></h5>
                                    <p>
                                    <?= $job->company ?>
                                    </p>
                                    <ul class="specific_info">
                                        <li>
                                            <img src="<?= base_url() ?>assets/images/location.svg" alt="">
                                            <span>
                                                <div><?= $job->location  ?></div>
                                            </span>
                                        </li>
                                        <!-- <li>
                                            <img src="images/teacher.svg" alt="">
                                            <span>
                                                <div>Not Specified</div>
                                            </span>
                                        </li> -->
                                        <!-- <li>
                                            <img class="sm_icon_pound" src="images/pound1.png" alt="">
                                            <span>Competitive</span>
                                        </li> -->
                                    </ul>
                                </div>
                            </div>
                            <div class="book_mark">
                                <a type="button">
                                    <img src="<?= base_url() ?>assets/images/icon-bookmark.svg" alt="">
                                </a>
                            </div>
                        </div>

                        <?php endforeach; ?>
                        
                        
                    </div>
                    <div class="cta text-center">
                        <a class="webBtn colorBtn" href="<?= $site_content['section3_link_url'] ?>">
                            <div><?= $site_content['section3_link_text'] ?></div>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <?php endif; ?>

        <!-- ==========testi-sec============= -->

        <?php if(!empty($testimonials)): ?>

        <section id="testi-sec">
            <div class="contain">
                <div class="sec-heading">
                    <!-- <h2>Your Success <strong>Story</strong> Is Next</h2> -->
                    <?= $site_content['section4_heading'] ?>
                </div>
                <div class="sec-content">
                    <!-- <p>Meet some of our clients who we matched with US employers. Your success story could be next.</p> -->
                    <?= $site_content['section4_detail'] ?>
                </div>
                <div class="owl-carousel story-carousel">

                <?php foreach($testimonials as $testi): ?>

                    <div class="item">
                        <div class="inner">
                            <div class="content">
                                <ul class="unorderList starWrp">

                                <?php for($i=1; $i<=5; $i++ ): ?>

                                    <li>
                                        <div class="img">
                                            <img src="<?= base_url() ?>assets/images/star.png" alt="">
                                        </div>
                                    </li>
                                    <?php endfor; ?>
                                    <!-- <li>
                                        <div class="img">
                                            <img src="images/star.png" alt="">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="img">
                                            <img src="images/star.png" alt="">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="img">
                                            <img src="images/star.png" alt="">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="img">
                                            <img src="images/star.png" alt="">
                                        </div>
                                    </li> -->
                                </ul>
                                <div class="profession">
                                    <?= $testi->detail ?>
                                </div>
                                <div class="name">
                                    <div class="image">
                                        <img src="<?= get_site_image_src('testimonials', $testi->image, 'thumb_', TRUE) ?>" alt="<?= $testi->name ?>">
                                    </div>
                                    <div class="lower-cntnt">
                                        <h5><?= $testi->name ?></h5>
                                        <p><?= $testi->designation ?></p>
                                    </div>
                                </div>
                                <div class="quote">
                                    <img src="<?= base_url() ?>assets/images/quote.png" alt="">
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php endforeach; ?>

                </div>
                <div class="cta text-center">
                    <a href="<?= $site_content['section4_link_url'] ?>" class="webBtn colorBtn"><?= $site_content['section4_link_text'] ?></a>
                </div>
            </div>
        </section>

        <?php endif; ?>
        <!-- ====sec_service===== -->
        <section id="sec_service">
            <div class="contain">
                <div class="sec_heading">
                    <h2><?= $site_content['section5_heading'] ?></h2>
                </div>
                <div class="sec_content">
                <?= $site_content['section5_detail'] ?>
                </div>
                <div class="flex">
                    <div class="col">
                        <div class="inner">
                            <div class="image">
                                <img src="<?= get_site_image_src("images/", $site_content['image5']) ?>" alt="">
                            </div>
                            <div class="content">
                                <h4><?= $site_content['sec5_title5'] ?></h4>
                                <p><?= $site_content['sec5_txt5'] ?></p>
                                <div class="cta">
                                    <a href="<?= $site_content['sec5_link_url5'] ?>" class="style-me"><?= $site_content['sec5_link_text5'] ?><i class="fa fa-angle-double-right"></i></a>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col">
                        <div class="inner">
                            <div class="image">
                                <img src="<?= get_site_image_src("images/", $site_content['image6']) ?>" alt="">
                            </div>
                            <div class="content">
                                <h4><?= $site_content['sec5_title6'] ?></h4>
                                <p><?= $site_content['sec5_txt6'] ?></p>
                                <div class="cta">
                                    <a href="<?= $site_content['sec5_link_url6'] ?>" class="style-me"><?= $site_content['sec5_link_text6'] ?><i class="fa fa-angle-double-right"></i></a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- =====sec_btnt====-->
        <section id="sec_btnt" style="background-image: url(<?= !empty($site_content['image4']) ? get_site_image_src("images/", $site_content['image4']) : base_url('assets/images/no-image.svg') ?>);">
            <div class="contain">
                <div class="flex">
                    <div class="col col1">
                        <div class="sec_heading">
                            <h2><?= $site_content['about_heading'] ?></h2>
                        </div>
                        <div class="content">
                        <?= $site_content['about_detail'] ?>
                        </div>
                    </div>
                    <div class="col col2">
                        <div class="cta">
                            <a href="<?= $site_content['about_link_url'] ?>" class="webBtn lightBtn"><?= $site_content['about_link_text'] ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>


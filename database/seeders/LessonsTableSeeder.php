<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;
use Illuminate\Support\Carbon;

class LessonsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('lessons')->insert([
            [
                "module_id" => 1,
                "lesson_title" => "USES OF SEWING TOOLS AND EQUIPMENT",
                "created_at" => Carbon::now('Asia/Manila'),
                "lesson_content" => '<p><strong>Expectation:</strong></p>
                <p>At the end of the module, you should be able to:</p>
                <ol>
                <li>Identify tools and equipment used in sewing.</li>
                <li>Categorize each tool according to its use.</li>
                <li>Appreciate the importance of knowing different tools used in sewing.</li>
                </ol>
                <p>&nbsp;</p>
                <p><strong>LOOKING BACK TO YOUR LESSON</strong></p>
                <p>What Is Dressmaking?&nbsp;</p>
                <p>As its name suggests, it refers to the assembly of specific types of dress, or clothing&nbsp;<br />items, particularly women&rsquo;s clothing. Dressmaking is an age-old profession that dates back&nbsp;<br />thousands of years. Some historians would even argue that the history of dressmaking goes&nbsp;<br />back as far as the invention of the needles. Once woven fabrics, like linen and silk, became&nbsp;<br />the norm, dressmaking as a career became very popular and commonplace. Many&nbsp;<br />dressmakers would cater mostly to wealthy aristocrats by means of creating clothes based&nbsp;<br />on illustrations of the latest styles.</p>
                <p>&nbsp;</p>
                <p><strong>BRIEF INTRODUCTION</strong></p>
                <p>Good tools are important in sewing. Your sewing machine and your sewing aids&nbsp;<br />should be selected as carefully as possible for good performance and long-lasting satisfaction.&nbsp;<br />We know that appropriate tools make work easier.<br />This lesson will provide you knowledge and skills in using sewing tools and equipment&nbsp;<br />correctly. To make the work light and easy, you should have a complete set of sewing tools&nbsp;<br />in your sewing box and a friendly sewing machine located in a sewing spot at home or at a&nbsp;<br />sewing area of your room.</p>
                <p>&nbsp;</p>
                <p><strong>Classification of Sewing Tools and Equipment</strong></p>
                <p><span style="text-decoration: underline;">Measuring Tools</span></p>
                <ol>
                <li>Tape Measure - Also known as tapeline, it is made of non-stretchable strip used in taking body measurements. It measures 150 centimeters on the front side and 60 inches on the other side.&nbsp;</li>
                <li>Sewing Gauge - This is a six-inch ruler made of aluminum or stiff cardboard with a slider used to measure small hem areas and short distances like hem folds, seam allowance, buttonholes, pleats, and tucks.&nbsp;</li>
                <li>Ruler - This is the most common measuring device; 12 inches long used to connect two points in drawing straight lines. It may be made of clear plastic or shellacked wood.</li>
                <li>Meter Stick or Yard Stick - This is a one meter long wooden or steel stick usually marked off in centimeters and millimeters and is used to measure fabric length by yard or meter.</li>
                </ol>
                <p><span style="text-decoration: underline;">Drafting</span> Tools</p>
                <ol>
                <li>&nbsp;L-Square - This is an aluminum ruler with 90 degrees angle used to draw perpendicular lines and to measure off&nbsp;<br />parallel lines. Two arms are connected perpendicularly and used to make construction lines in pattern drafting.&nbsp;</li>
                <li>Hip Curve - It is a curve stick made of metal or wood calibrated on both sides used to form the hipline and other areas of garments that need to be curved.&nbsp;</li>
                <li>French Curve - It is an instrument made of flat metal or wood used to shape the neckline, armholes, and collar.</li>
                </ol>
                <p><span style="text-decoration: underline;">Cutting Tools</span></p>
                <ol>
                <li>Shears - These are for cutting fabric, paper, and other materials.</li>
                </ol>
                <ol>
                <li style="list-style-type: none;">
                <ol style="list-style-type: lower-alpha;">
                <li>Cutting Shears - The blades are straight and best for cutting fabrics usually 7-12 inches long.&nbsp;</li>
                <li>Pinking Shears - This pair of shears has a zigzag edge used to cut the edge of the seam allowance of fabric that does not ravel. It is used also for cutting decorative materials.&nbsp;</li>
                <li>Scalloping Shears - This tool has scallop blades used to cut parts of garments a with series of uniform scallops.</li>
                </ol>
                </li>
                <li>Scissors - These are used for cutting hanging threads, excess fabrics of a seam, trimming hair, and other purposes. It may be made of plastic with metal or all metal.</li>
                <li>Buttonhole Scissors - These are used for cutting buttonholes. The blades have a square shape at the joint of scissors to control cutting the cloth off the buttonhole area.</li>
                <li>Embroidery Scissors - It is sharp-pointed scissors usually 4-5 inches long used in cutting fine delicate cloth and thread in embroidery work.</li>
                <li>Seam Ripper - This tool is intended for cutting off stitches of a seam. Care in using this instrument is required to prevent the cloth from being damaged.</li>
                </ol>
                <p><span style="text-decoration: underline;">Marking Tools</span></p>
                <ol>
                <li>Tailor&rsquo;s Chalk - It is available in a variety of colors and is used to mark the fabric. It is made of hard chalk and can be removed by brushing.</li>
                <li>Tracing Wheel - This is an instrument with a serrated edge wheel that produces dots on the fabric. The smooth one creates a straight, solid line.</li>
                <li>Dressmaker&rsquo;s Carbon Paper - It is a specially waxed carbon paper that transfers the tracing wheel&rsquo;s markings to the fabric. This is available in different brands with different instructions. Follow the instructions for a particular brand.&nbsp;</li>
                </ol>
                <p><span style="text-decoration: underline;">Sewing Aids</span></p>
                <ol>
                <li>Pins - Available in two kinds, one with a colored head for easy handling and the other with small steel pins, both used to fasten two or three materials together.&nbsp;</li>
                <li>Pin Cushion - It is a cushion available in different shapes and colors used to hold pins and needles to prevent them from scattering in the place.</li>
                <li>Hand needles - These are available in different sizes and used for temporary stitches, hemming, and other sewing purposes.</li>
                <li>Thimble - This is a small cup placed on the tip of the middle finger to protect it from being pricked by the needle while sewing. It is made of metal or plastic.</li>
                <li>Threader - This is a diamond-shaped wire attached to a handle and used to insert the thread through the needle eye</li>
                </ol>'
            ],
            [
                "module_id" => 2,
                "lesson_title" => "SYSTEM OF MEASUREMENTS",
                "created_at" => Carbon::now('Asia/Manila'),
                "lesson_content" => '<p><strong>Expectations:</strong></p>
                <p>At the end of the module, you should be able to:</p>
                <ol>
                    <li>Apply the system of measurement (conversion)</li>
                    <li>Read the tape measure</li>
                    <li>Practice writing accurate measurements from tape measure</li>
                </ol>
                <p>&nbsp;</p>
                <p><strong>BRIEF INTRODUCTION</strong></p>
                <p>A simple calculation is an easy mathematical application used to determine the accurate measurement of body parts, length and width of materials, and cost needed to create apparel.&nbsp;</p>
                <p>This is the process in which the four fundamentals of operations (MDAS) are involved.</p>
                <p><br />Length and Width of Materials - In measuring the length and width of materials needed such as fabrics, we also need the use of the Metric measurement system.</p>
                <p style="text-align: center;"><span style="text-decoration: underline;">Metric Conversion Chart for Fabric and Sewing</span></p>
                <p><img style="display: block; margin-left: auto; margin-right: auto;" src="https://cdn.discordapp.com/attachments/1164451671196311704/1224984259379593216/image.png?ex=661f7a7e&amp;is=660d057e&amp;hm=45867595f57b4f0a66208d60563022586ae63aadaa09e87c5cf0af84c6a070ec&amp;" alt="" width="634" height="343" /></p>
                <p>Example:</p>
                <p style="padding-left: 40px;">1. How many inches are there in a 100 centimeters width of fabric?</p>
                <p style="padding-left: 40px;">Answer:</p>
                <p style="padding-left: 80px;">Given: 1 inch = 2.54 cm<br />&nbsp;Width of fabric = 100 cm Equivalent of an inch to cm = 2.54&nbsp;</p>
                <p style="padding-left: 80px;">Calculation: 100 cm = 39.37 inches<br />2.54 cm</p>
                <p style="padding-left: 40px;">2. How many centimeters are there in a 60 inches length of fabric?</p>
                <p style="padding-left: 40px;">Answer:</p>
                <p style="padding-left: 80px;">Given: 1 inch = 2.54 cm<br />Length of fabric = 60 inches</p>
                <p style="padding-left: 80px;"><br />Equivalent of a cm to an inch = 2.54 cm<br />Calculation: 60 inches X 2.54 cm<br />152.4 cm</p>
                <p style="padding-left: 80px;">&nbsp;</p>
                <p>Metric: now used in most countries, length and distance are measured in millimeters, centimeter&rsquo;s, and meters.</p>
                <p>English or Imperial: a system that dates to the Middle Ages and named after the British Empire. Length is measured in inches, feet, and yards. It is still used throughout the UK, USA, and Canada.</p>
                <p>&nbsp;</p>
                <p><span style="text-decoration: underline;">How to read a sewing tape measure in inches</span></p>
                <p>The markings on it are applied with the main divisions with an interval of 1 inch and intermediate &ndash; ⅛ or 1/16 in.</p>
                <p>An inch is divided into 2, 4, 8, 16 equal parts so the measurement in inches is something like &ldquo;2 3/8&rdquo; or &ldquo;5 3/16&rdquo;. And the decimal point does not make real sense for inches.</p>
                <p><span style="text-decoration: underline;">How to read a tape measure in millimeters</span></p>
                <p>The markings on it are applied with the main divisions with an interval of 1 cm and intermediate &ndash; 1 mm.&nbsp;</p>
                <p>A centimeter is divided into 10 equal parts &ndash; millimeters and one can express fractions with a decimal point (2.3cm &ndash; 2cm 3mm or 23 mm).</p>
                '
            ]
        ]);
        DB::table('lessons')->insert([
            [
                "module_id" => 2,
                "lesson_title" => "TAKING BODY MEASUREMENT",
                "created_at" => Carbon::now('Asia/Manila'),
            ],
            [
                "module_id" => 3,
                "lesson_title" => "ASSESS THE APPROPRIATENESS OF DESIGN  BASED ON THE CLIENTS FEATURE",
                "created_at" => Carbon::now('Asia/Manila'),
            ],
            [
                "module_id" => 3,
                "lesson_title" => "ELEMENTS AND PRINCIPLES OF DESIGN",
                "created_at" => Carbon::now('Asia/Manila'),
            ],
            [
                "module_id" => 3,
                "lesson_title" => "Basic Hand stitches",
                "created_at" => Carbon::now('Asia/Manila'),
            ],
            [
                "module_id" => 4,
                "lesson_title" => "Clean and Lubricate the Machine",
                "created_at" => Carbon::now('Asia/Manila'),
            ],
            [
                "module_id" => 4,
                "lesson_title" => "OPERATE MACHINE AND ASSESS ITS PERFORMANCE BRIEF INTRODUCTION",
                "created_at" => Carbon::now('Asia/Manila'),
            ],
            [
                "module_id" => 4,
                "lesson_title" => "RESOLVE COMMON SEWING MACHINE TROUBLES",
                "created_at" => Carbon::now('Asia/Manila'),
            ],
            [
                "module_id" => 4,
                "lesson_title" => "OBSERVE PROPER HANDLING AND CLEANING OF THE MACHINE",
                "created_at" => Carbon::now('Asia/Manila'),
            ],
            [
                "module_id" => 5,
                "lesson_title" => "IDENTIFY AND EVALUATE HAZARDS AND RISKS",
                "created_at" => Carbon::now('Asia/Manila'),
            ],
            [
                "module_id" => 5,
                "lesson_title" => "WORKPLACE HAZARD AND RISK",
                "created_at" => Carbon::now('Asia/Manila'),
            ],
            [
                "module_id" => 5,
                "lesson_title" => "OCCUPATIONAL SAFETY AND HEALTH",
                "created_at" => Carbon::now('Asia/Manila'),
            ],
            [
                "module_id" => 6,
                "lesson_title" => "SEW A SIMPLE FACE MASK",
                "created_at" => Carbon::now('Asia/Manila'),
            ],
            [
                "module_id" => 6,
                "lesson_title" => "Sewing of a simple Face Mask",
                "created_at" => Carbon::now('Asia/Manila'),
            ],
            [
                "module_id" => 7,
                "lesson_title" => "PACKAGING AND MARKETING FINISHED PRODUCT",
                "created_at" => Carbon::now('Asia/Manila'),
            ],
            [
                "module_id" => 7,
                "lesson_title" => "Packaging of Finished Product",
                "created_at" => Carbon::now('Asia/Manila'),
            ],
            [
                "module_id" => 7,
                "lesson_title" => "Costing and Pricing",
                "created_at" => Carbon::now('Asia/Manila'),
            ],
            [
                "module_id" => 7,
                "lesson_title" => "Product Marketing",
                "created_at" => Carbon::now('Asia/Manila'),
            ],
        ]);
    }
}

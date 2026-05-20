<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use Faker\Factory as Faker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Lesson::query()->delete();
        
        $faker = Faker::create('vi_VN');
        
        $videoUrls = [
            'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'https://www.youtube.com/embed/9bZkp7q19f0',
            'https://www.youtube.com/embed/jNQXAC9IVRw',
            'https://www.youtube.com/embed/VOC3huqHrRQ',
            'https://www.youtube.com/embed/kJQP7kiw9Fk',
        ];

        $lessonTitles = [
            'Nhập môn Lập trình với C/C++' => [
                'Giới thiệu C/C++ và cài đặt',
                'Biến, kiểu dữ liệu và toán tử',
                'Câu lệnh điều kiện và vòng lặp',
                'Hàm và modularization',
                'Mảng và chuỗi',
                'Con trỏ (Pointers)',
                'Định dạng file và IO',
                'Xử lý lỗi và debugging',
            ],
            'Cấu trúc dữ liệu và Giải thuật' => [
                'Mảng và danh sách liên kết',
                'Stack (Ngăn xếp)',
                'Queue (Hàng đợi)',
                'Cây nhị phân (Binary Tree)',
                'Đồ thị (Graph)',
                'Bảng băm (Hash Table)',
                'Sắp xếp - Sorting Algorithms',
            ],
            'Kỹ thuật lập trình nâng cao' => [
                'Design Patterns cơ bản',
                'Singleton Pattern',
                'Factory Pattern',
                'Observer Pattern',
                'Decorator Pattern',
                'MVC Architecture',
                'Clean Code và Best Practices',
            ],
            'Lập trình hướng đối tượng (OOP)' => [
                'Khái niệm Class và Object',
                'Encapsulation (Đóng gói)',
                'Inheritance (Kế thừa)',
                'Polymorphism (Đa hình)',
                'Abstract Class và Interface',
                'Composition vs Inheritance',
            ],
            'Cơ sở dữ liệu và Hệ quản trị CSDL' => [
                'Khái niệm cơ bản về CSDL',
                'Mô hình Relational',
                'SQL - SELECT và WHERE',
                'JOIN - Kết hợp bảng',
                'Aggregate Functions',
                'Subqueries và CTE',
                'Transactions và ACID',
                'Optimization và Indexing',
            ],
            'Hệ điều hành' => [
                'Giới thiệu Hệ Điều Hành',
                'Process và Thread',
                'CPU Scheduling',
                'Memory Management',
                'Virtual Memory',
                'File System',
            ],
            'Mạng máy tính' => [
                'Mô hình OSI và TCP/IP',
                'IP Addressing và Subnetting',
                'Routing Protocols',
                'TCP/UDP Protocol',
                'DNS và DHCP',
                'Network Security',
            ],
            'Phân tích và Thiết kế hệ thống thông tin' => [
                'Vòng đời phát triển phần mềm',
                'Requirements Analysis',
                'Design Patterns',
                'UML Diagrams',
                'Database Design',
                'System Testing',
            ],
            'Lập trình Web Fullstack' => [
                'HTML5 cơ bản',
                'CSS3 và Flexbox',
                'JavaScript cơ bản',
                'DOM Manipulation',
                'Backend với Node.js/Express',
                'RESTful API',
                'Database integration',
                'Deployment và DevOps',
            ],
            'Phát triển ứng dụng di động' => [
                'Giới thiệu Android Studio',
                'Activity và Fragment',
                'UI Components',
                'Intent và Navigation',
                'Data Storage',
                'Network calls với REST API',
                'Threading và Background Tasks',
                'Publishing ứng dụng',
            ],
        ];

        $lessonContent = [
            'Bài 1: Giới thiệu C/C++ và cài đặt' => 'C/C++ là hai ngôn ngữ lập trình mạnh mẽ được sử dụng rộng rãi trong phát triển phần mềm hệ thống, ứng dụng desktop, và các chương trình hiệu năng cao. C là ngôn ngữ lập trình thủ tục được phát triển vào những năm 1970 bởi Dennis Ritchie, trong khi C++ là phiên bản hướng đối tượng được tạo ra vào những năm 1980 bởi Bjarne Stroustrup. Trong khóa học này, chúng ta sẽ học cách cài đặt trình biên dịch (cả GCC và Visual Studio), thiết lập môi trường phát triển, hiểu cấu trúc thư mục dự án, và tạo chương trình "Hello World" đầu tiên. Chúng ta cũng sẽ tìm hiểu về quá trình biên dịch, liên kết, và thực thi chương trình.',
            'Bài 2: Biến, kiểu dữ liệu và toán tử' => 'Biến là vùng bộ nhớ được đặt tên dùng để lưu trữ dữ liệu trong chương trình. Mỗi biến có một kiểu dữ liệu xác định kích thước và phạm vi giá trị nó có thể lưu giữ. Chúng ta sẽ tìm hiểu về các kiểu dữ liệu cơ bản: int (số nguyên), float (số thực), char (ký tự), bool (boolean), và các kiểu dữ liệu mở rộng. Bài học cũng bao gồm các toán tử: toán tử số học (+, -, *, /, %), toán tử so sánh (==, !=, <, >, <=, >=), toán tử logic (&&, ||, !), và toán tử gán (=, +=, -=, etc.). Chúng ta sẽ viết các chương trình để thực hành khai báo biến, gán giá trị, và thực hiện các phép tính.',
            'Bài 3: Câu lệnh điều kiện và vòng lặp' => 'Câu lệnh điều kiện (if, else if, else) và switch case cho phép chương trình đưa ra quyết định dựa trên các điều kiện khác nhau. Vòng lặp (for, while, do-while) cho phép lặp lại một khối code nhiều lần. Bài này sẽ giới thiệu cách viết các điều kiện phức tạp, sử dụng các toán tử logic để kết hợp nhiều điều kiện, và tối ưu hóa vòng lặp. Chúng ta sẽ viết các chương trình để tính giai thừa, kiểm tra số nguyên tố, và giải quyết các bài toán thực tế.',
            'Bài 4: Hàm và modularization' => 'Hàm là một khối code có tên, có thể được gọi lại nhiều lần từ các chỗ khác nhau trong chương trình. Nó giúp chia nhỏ chương trình thành các phần dễ quản lý, tái sử dụng code, và giảm độ phức tạp. Bài này giải thích cách định nghĩa hàm (tên, tham số, kiểu trả về), gọi hàm, và truyền tham số (truyền giá trị vs truyền tham chiếu). Chúng ta sẽ tìm hiểu về phạm vi biến (scope), biến toàn cục vs địa phương, và cách sử dụng hàm đệ quy.',
            'Bài 5: Mảng và chuỗi' => 'Mảng là tập hợp các phần tử có cùng kiểu dữ liệu được lưu trữ liên tiếp trong bộ nhớ. Chuỗi là mảng các ký tự kết thúc bằng ký tự null (\0). Bài này tìm hiệu cách khai báo mảng, truy cập phần tử, duyệt mảng, và tìm kiếm. Chúng ta sẽ viết các chương trình để sắp xếp mảng, tìm phần tử lớn nhất, và xử lý chuỗi (ghép chuỗi, tìm chuỗi con, đảo chuỗi).',
            'Bài 6: Con trỏ (Pointers)' => 'Con trỏ là một biến lưu trữ địa chỉ bộ nhớ của một biến khác. Nó là một trong những khái niệm quan trọng nhất trong C/C++. Bài này giải thích cách khai báo con trỏ, toán tử & (lấy địa chỉ) và * (truy cập giá trị), số học con trỏ, và con trỏ null. Chúng ta sẽ tìm hiểu về cách sử dụng con trỏ để truyền tham chiếu cho hàm, cấp phát bộ nhớ động (new/delete), và quản lý bộ nhớ hiệu quả.',
            'Bài 7: Định dạng file và IO' => 'Input/Output (IO) là cách chương trình giao tiếp với người dùng hoặc các file trên đĩa cứng. Bài này giới thiệu cách đọc từ bàn phím (cin, scanf), ghi vào màn hình (cout, printf), và xử lý file (ifstream, ofstream). Chúng ta sẽ tìm hiểu về định dạng dữ liệu, xử lý lỗi IO, và viết các chương trình để đọc file, ghi file, và xử lý dữ liệu từ file.',
            'Bài 8: Xử lý lỗi và debugging' => 'Mọi chương trình đều có lỗi, được gọi là bug. Bài này dạy cách xác định các loại lỗi (compile-time errors, runtime errors, logic errors), sử dụng debugger để tìm lỗi, viết assert để kiểm tra điều kiện, và xử lý exception. Chúng ta sẽ học cách sử dụng các công cụ debugging như GDB, Visual Studio Debugger, và viết code an toàn hơn.',
            'Bài 1: Mảng và danh sách liên kết' => 'Cấu trúc dữ liệu là cách tổ chức dữ liệu để cho phép truy cập và sửa đổi hiệu quả. Mảng là cấu trúc dữ liệu đơn giản nhất với truy cập nhanh O(1) nhưng kích thước cố định. Danh sách liên kết (linked list) là cấu trúc dữ liệu linh hoạt hơn, cho phép thêm/xóa phần tử dễ dàng nhưng truy cập chậm hơn O(n). Bài này so sánh ưu nhược điểm của hai cấu trúc này, và giải thích cách triển khai danh sách liên kết. Chúng ta sẽ viết code để thêm, xóa, tìm kiếm phần tử trong danh sách liên kết.',
            'Bài 2: Stack (Ngăn xếp)' => 'Stack là một cấu trúc dữ liệu hoạt động theo nguyên tắc "Last In First Out" (LIFO) - phần tử vào sau cùng được lấy ra trước tiên. Nó được sử dụng rộng rãi trong quản lý hàm gọi (call stack), đánh giá biểu thức toán học (infix sang postfix), kiểm tra dấu ngoặc cân bằng, và backtracking. Bài học này giải thích các thao tác push (thêm), pop (xóa), peek (xem đỉnh), và isEmpty. Chúng ta sẽ triển khai stack bằng mảng và danh sách liên kết, rồi giải quyết các bài toán thực tế.',
            'Bài 3: Queue (Hàng đợi)' => 'Queue là cấu trúc dữ liệu hoạt động theo nguyên tắc "First In First Out" (FIFO) - phần tử vào trước được lấy ra trước tiên. Nó được sử dụng trong các hệ thống xử lý công việc (job queue), mô phỏng (simulation), BFS trong đồ thị, và xử lý sự kiện. Bài này giải thích các thao tác enqueue (thêm), dequeue (xóa), peek, và isEmpty. Chúng ta sẽ triển khai queue với mảng vòng (circular queue) để sử dụng bộ nhớ hiệu quả.',
            'Bài 4: Cây nhị phân (Binary Tree)' => 'Cây nhị phân là cấu trúc dữ liệu phi tuyến tính, mỗi node có tối đa hai nhánh (trái và phải). Nó cho phép tổ chức dữ liệu theo cấu trúc hình cây, cho phép tìm kiếm và sắp xếp hiệu quả. Kiểu đặc biệt của cây nhị phân như BST (Binary Search Tree), AVL Tree, và Heap có các tính chất riêng. Bài học này giải thích cách duyệt cây (inorder, preorder, postorder), tìm kiếm, thêm, xóa node, và tính độ cao cây.',
            'Bài 5: Đồ thị (Graph)' => 'Đồ thị là tập hợp các node (đỉnh) và cạnh nối chúng. Nó được sử dụng để mô tả mối quan hệ giữa các đối tượng như mạng lưới, bản đồ đường đi, mạng xã hội, và các hệ thống phức tạp. Bài này giải thích các loại đồ thị (có hướng, vô hướng, có trọng số), biểu diễn đồ thị (ma trận kề, danh sách kề), và các thuật toán duyệt (BFS, DFS).',
            'Bài 6: Bảng băm (Hash Table)' => 'Bảng băm là cấu trúc dữ liệu cho phép tìm kiếm với độ phức tạp trung bình O(1). Nó sử dụng hàm băm để ánh xạ khóa thành chỉ số trong một mảng. Bài học này giải thích cách thiết kế hàm băm, xử lý va chạm (collision), và các chiến lược như chaining và open addressing. Chúng ta sẽ triển khai bảng băm đơn giản và giải quyết các bài toán như kiếm các phần tử trùng lặp.',
            'Bài 7: Sắp xếp - Sorting Algorithms' => 'Sắp xếp là một trong những vấn đề cơ bản của khoa học máy tính với nhiều ứng dụng thực tế. Bài này giới thiệu các thuật toán sắp xếp khác nhau: bubble sort (O(n²)), insertion sort (O(n²)), selection sort (O(n²)), merge sort (O(n log n)), quick sort (O(n log n) trung bình), và heap sort (O(n log n)). Bài học cũng đề cập đến tính ổn định của sắp xếp, in-place sorting, và so sánh ưu nhược điểm.',
            'Bài 1: Design Patterns cơ bản' => 'Design pattern là các giải pháp tái sử dụng được cho những vấn đề phổ biến trong thiết kế phần mềm. Chúng là kết quả của kinh nghiệm của hàng ngàn lập trình viên và giúp code trở nên linh hoạt, dễ bảo trì, dễ mở rộng, và dễ kiểm thử. Các design pattern được chia thành ba loại chính: Creational (tạo đối tượng), Structural (cấu trúc đối tượng), và Behavioral (hành vi đối tượng). Bài này sẽ giới thiệu khái niệm chung về design pattern và tại sao nên sử dụng chúng.',
            'Bài 2: Singleton Pattern' => 'Singleton Pattern là một design pattern Creational đảm bảo rằng một lớp chỉ có một thực thể (instance) duy nhất và cung cấp một điểm truy cập toàn cục đến thực thể đó. Nó được sử dụng cho các tài nguyên có chi phí cao như database connection, logger, configuration manager, thread pool, và connection pool. Bài học này giải thích cách triển khai Singleton Pattern (eager vs lazy initialization), thread-safety, và các tình huống sử dụng thực tế.',
            'Bài 3: Factory Pattern' => 'Factory Pattern là một design pattern Creational cung cấp một cách để tạo các đối tượng mà không cần chỉ định chính xác các lớp của chúng. Nó giúp tách rời code người dùng từ các lớp cụ thể, làm cho code dễ bảo trì và mở rộng khi thêm lớp mới. Bài này giải thích Simple Factory, Factory Method, và Abstract Factory với ví dụ thực tế như tạo các loại database driver khác nhau.',
            'Bài 4: Observer Pattern' => 'Observer Pattern là một design pattern Behavioral định nghĩa mối quan hệ một-nhiều giữa các đối tượng. Khi một đối tượng (subject) thay đổi trạng thái, tất cả các observer khác sẽ được thông báo tự động. Nó được sử dụng trong các hệ thống sự kiện, MVC architecture, và reactive programming. Bài học giải thích cách triển khai Observer Pattern, đăng ký/hủy đăng ký observer, và xử lý sự kiện.',
            'Bài 5: Decorator Pattern' => 'Decorator Pattern là một design pattern Structural cho phép bạn thêm hành vi mới một cách động vào các đối tượng mà không cần sửa đổi lớp của chúng. Nó là một giải pháp thay thế cho thừa kế để mở rộng chức năng. Ví dụ như thêm chức năng logging, encryption, compression vào một HTTP request handler mà không cần tạo các lớp con. Bài học giải thích cách hay triển khai Decorator Pattern và so sánh với thừa kế.',
            'Bài 6: MVC Architecture' => 'MVC (Model-View-Controller) là một mô hình kiến trúc phổ biến trong phát triển ứng dụng web và desktop. Nó tách ứng dụng thành ba thành phần chính: Model (quản lý dữ liệu), View (giao diện người dùng), và Controller (logic xử lý sự kiện). MVC giúp code có tổ chức tốt, dễ kiểm thử, và dễ bảo trì. Bài học giải thích tương tác giữa ba thành phần, các biến thể như MVP và MVVM.',
            'Bài 7: Clean Code và Best Practices' => 'Clean Code là việc viết code dễ hiểu, dễ bảo trì, dễ mở rộng, và dễ kiểm thử. Bài này giới thiệu các nguyên tắc: đặt tên có nghĩa, hàm nhỏ và đơn giản, chú thích rõ ràng, xử lý lỗi đúng cách, DRY (Don\'t Repeat Yourself), SOLID principles. Chúng ta sẽ học cách tái cấu trúc code, sử dụng linter và code formatter, viết unit test, và review code.',
            'Bài 1: Khái niệm Class và Object' => 'Lập trình hướng đối tượng (OOP) dựa trên khái niệm class và object. Class là bản thiết kế (template) mô tả cấu trúc và hành vi của một đối tượng. Object là thực thể được tạo từ class. Bài học này giới thiệu cách định nghĩa class, khai báo thuộc tính và phương thức, tạo constructor, và tạo object. Chúng ta sẽ tìm hiểu về this pointer/reference và cách sử dụng class trong các dự án thực tế.',
            'Bài 2: Encapsulation (Đóng gói)' => 'Encapsulation là nguyên tắc ẩn dấu chi tiết nội bộ của một đối tượng, chỉ cho phép truy cập thông qua giao diện công khai. Nó được thực hiện thông qua các access modifier: public (công khai), private (chỉ trong lớp), protected (trong lớp và lớp con). Encapsulation giúp bảo vệ dữ liệu, kiểm soát truy cập, và dễ thay đổi triển khai nội bộ mà không ảnh hưởng đến code bên ngoài. Bài học giải thích cách sử dụng getter/setter.',
            'Bài 3: Inheritance (Kế thừa)' => 'Inheritance cho phép một lớp (lớp con) kế thừa các thuộc tính và phương thức từ lớp khác (lớp cha). Nó thúc đẩy tái sử dụng code, tạo mối quan hệ phân cấp giữa các lớp, và cho phép polymorphism. Bài học giải thích cách kế thừa (public, protected, private), constructor của lớp con, super (gọi phương thức lớp cha), và nhược điểm của kế thừa sâu.',
            'Bài 4: Polymorphism (Đa hình)' => 'Polymorphism cho phép các đối tượng có các loại khác nhau phản ứng với cùng một thông điệp theo cách khác nhau. Nó được thực hiện thông qua method overriding (ghi đè phương thức lớp cha) và method overloading (cùng tên nhưng tham số khác). Polymorphism tạo code linh hoạt và dễ mở rộng. Bài này giải thích virtual function và dynamic binding trong C++.',
            'Bài 5: Abstract Class và Interface' => 'Abstract class là lớp không thể tạo object trực tiếp, chỉ được dùng làm lớp cha. Interface (trong các ngôn ngữ như Java) định nghĩa hợp đồng mà các lớp phải tuân theo. Cả hai đều không được có triển khai hay chỉ có triển khai một phần. Bài học giải thích abstract method, cách buộc lớp con phải triển khai trong C++ sử dụng pure virtual function.',
            'Bài 6: Composition vs Inheritance' => 'Composition và inheritance là hai cách để tái sử dụng code và xây dựng các lớp phức tạp. Inheritance tạo mối quan hệ "is-a" (là một loại), trong khi composition tạo mối quan hệ "has-a" (có một). Bài này so sánh ưu nhược điểm của hai cách, công thức "thích hợp composition hơn inheritance", và khi nào nên sử dụng cách này hay cách kia.',
            'Bài 1: Khái niệm cơ bản về CSDL' => 'Cơ sở dữ liệu (CSDL) là nơi lưu trữ dữ liệu có tổ chức một cách có cấu trúc. Bài học này giới thiệu những khái niệm cơ bản: bảng (table) - tập hợp hàng và cột, hồ sơ (record) - một hàng dữ liệu, trường (field) - một cột dữ liệu. Tầm quan trọng của CSDL là cho phép lưu trữ, tìm kiếm, cập nhật dữ liệu hiệu quả. Chúng ta sẽ tìm hiểu về các hệ quản trị CSDL phổ biến như MySQL, PostgreSQL, Oracle, SQL Server.',
            'Bài 2: Mô hình Relational' => 'Mô hình relational là tiêu chuẩn công nghiệp để thiết kế CSDL. Nó tổ chức dữ liệu thành các bảng với hàng (tuple) và cột (attribute). Các bảng được liên kết nhau thông qua khóa chính (primary key) - định danh duy nhất cho mỗi hàng, và khóa ngoại (foreign key) - tham chiếu đến khóa chính của bảng khác. Bài học giải thích các khái niệm này, các mối quan hệ (one-to-one, one-to-many, many-to-many), và cách vẽ ER diagram.',
            'Bài 3: SQL - SELECT và WHERE' => 'SQL (Structured Query Language) là ngôn ngữ chuẩn để truy vấn và quản lý CSDL. Câu lệnh SELECT được sử dụng để truy xuất dữ liệu từ bảng. Mệnh đề WHERE lọc dữ liệu dựa trên các điều kiện. Bài học này dạy cú pháp SELECT, các phép toán so sánh và logic, LIKE cho tìm kiếm mẫu, ORDER BY để sắp xếp, LIMIT để giới hạn hàng. Chúng ta sẽ viết các truy vấn để lấy dữ liệu phức tạp.',
            'Bài 4: JOIN - Kết hợp bảng' => 'JOIN là cách kết hợp dữ liệu từ hai bảng hoặc nhiều hơn dựa trên điều kiện liên kết. Có các loại JOIN: INNER JOIN (chỉ lấy hàng khớp), LEFT JOIN (lấy tất cả hàng bảng trái), RIGHT JOIN (lấy tất cả hàng bảng phải), FULL OUTER JOIN (lấy tất cả hàng từ cả hai bảng), CROSS JOIN (tích đề các). Bài học giải thích cách sử dụng mỗi loại JOIN, viết điều kiện ON, và xử lý NULL values.',
            'Bài 5: Aggregate Functions' => 'Aggregate functions như COUNT, SUM, AVG, MAX, MIN cho phép tính toán tổng hợp trên tập dữ liệu. COUNT đếm số hàng, SUM cộng giá trị, AVG tính trung bình, MAX/MIN tìm giá trị lớn nhất/nhỏ nhất. Chúng thường được sử dụng kết hợp với GROUP BY để phân nhóm dữ liệu và tính toán theo nhóm, và HAVING để lọc nhóm. Bài học giải thích cách sử dụng và các bẫy thường gặp.',
            'Bài 6: Subqueries và CTE' => 'Subqueries là các truy vấn lồng bên trong các truy vấn khác, cho phép tách nhỏ logic truy vấn phức tạp. CTE (Common Table Expression) dùng với WITH clause cung cấp cách định nghĩa bảng tạm thời trong truy vấn, làm code dễ đọc hơn. Bài học giải thích cách sử dụng subqueries trong SELECT, WHERE, FROM, các loại subqueries (scalar, row, table), và recursive CTE.',
            'Bài 7: Transactions và ACID' => 'Transaction là một nhóm các hoạt động SQL được thực hiện như một đơn vị nguyên tử - hoặc tất cả thành công, hoặc tất cả thất bại. ACID là bốn tính chất của transaction: Atomicity (nguyên tử), Consistency (nhất quán), Isolation (cô lập), Durability (bền vững). Bài học giải thích cách sử dụng BEGIN, COMMIT, ROLLBACK, các mức isolation level (Read Uncommitted, Read Committed, Repeatable Read, Serializable).',
            'Bài 8: Optimization và Indexing' => 'Tối ưu hóa truy vấn là việc làm cho CSDL chạy nhanh hơn, đặc biệt với dữ liệu lớn. Index là công cụ quan trọng để tăng tốc độ tìm kiếm dữ liệu bằng cách tạo cấu trúc dữ liệu phụ. Loại index: primary index, unique index, composite index. Bài học giải thích khi nào nên tạo index, nhược điểm của index (làm chậm INSERT/UPDATE), và cách phân tích performance truy vấn với EXPLAIN.',
            'Bài 1: Giới thiệu Hệ Điều Hành' => 'Hệ Điều Hành (HDH) là phần mềm quản lý tài nguyên máy tính (CPU, bộ nhớ, đĩa, network) và cung cấp các dịch vụ cho các ứng dụng. Các HDH phổ biến: Windows, Linux, macOS, Android, iOS. Bài học giới thiệu vai trò của HDH, các chức năng chính (quản lý process, bộ nhớ, file system, IO), và lịch sử phát triển của các HDH.',
            'Bài 2: Process và Thread' => 'Process là một chương trình đang chạy với không gian bộ nhớ riêng. Thread là một đơn vị nhỏ hơn trong process, chia sẻ bộ nhớ với các thread khác trong cùng process. Bài học giải thích sự khác biệt, lợi ích của multi-threading, vòng đời của process/thread (new, ready, running, blocked, terminated), và cách quản lý chúng.',
            'Bài 3: CPU Scheduling' => 'CPU Scheduling quyết định process/thread nào được chạy trên CPU tại một thời điểm, với mục tiêu tối đa hóa độ sử dụng CPU và giảm thời gian chờ. Các thuật toán scheduling: FCFS (First Come First Serve), SJF (Shortest Job First), Round Robin, Priority Scheduling, Multi-level Queue. Bài học giải thích metrics như waiting time, turnaround time, response time.',
            'Bài 4: Memory Management' => 'Memory Management là cách HDH cấp phát và quản lý bộ nhớ cho các process. Bộ nhớ được chia thành các vùng: kernel space (dành cho kernel), user space (dành cho ứng dụng). Các kỹ thuật: contiguous allocation, paging (chia thành page), segmentation (chia thành segment). Bài học giải thích fragmentation và cách xử lý.',
            'Bài 5: Virtual Memory' => 'Virtual Memory cho phép sử dụng đĩa cứng như bộ nhớ bổ sung, cho phép chạy các ứng dụng lớn hơn bộ nhớ vật lý. Nó sử dụng paging hay segmentation với page table để ánh xạ địa chỉ ảo sang địa chỉ vật lý. Page fault xảy ra khi truy cập page không có trong bộ nhớ vật lý, HDH sẽ tải từ đĩa. Bài học giải thích page replacement algorithm (FIFO, LRU).',
            'Bài 6: File System' => 'File System tổ chức các tệp trên đĩa cứng thành cấu trúc thư mục cây. Bài học giải thích cấu trúc thư mục, inode (chứa metadata của file), các thao tác với tệp (tạo, xóa, sửa), quyền truy cập file (rwx cho user, group, others). Các hệ thống tệp phổ biến: FAT, NTFS, ext4, APFS, ZFS.',
            'Bài 1: Mô hình OSI và TCP/IP' => 'Mô hình OSI (Open Systems Interconnection) có 7 lớp mô tả cách truyền thông diễn ra: Physical, Data Link, Network, Transport, Session, Presentation, Application. TCP/IP là mô hình thực tế được sử dụng trên internet với 4 lớp chính: Link, Internet, Transport, Application. Bài học giải thích vai trò của mỗi lớp, các giao thức ở mỗi lớp, và so sánh hai mô hình.',
            'Bài 2: IP Addressing và Subnetting' => 'IP Address là định danh duy nhất 32-bit cho mỗi thiết bị trên mạng IPv4 (hoặc 128-bit cho IPv6). Nó được chia thành network part và host part. Subnetting là cách chia một mạng thành các mạng nhỏ hơn bằng cách sử dụng subnet mask. CIDR notation (Classless Inter-Domain Routing) như 192.168.1.0/24 là cách hiện đại để biểu diễn IP và subnet mask. Bài học giải thích cách tính network address, broadcast address, và available host addresses.',
            'Bài 3: Routing Protocols' => 'Routing là quá trình xác định đường đi tốt nhất cho các gói tin qua mạng. Router sử dụng bảng định tuyến (routing table) để quyết định gửi gói tin đến bộ định tuyến nào tiếp theo. Các routing protocols: RIP (Routing Information Protocol), OSPF (Open Shortest Path First), BGP (Border Gateway Protocol). Bài học giải thích khái niệm metric, hop count, và convergence.',
            'Bài 4: TCP/UDP Protocol' => 'TCP và UDP là hai giao thức chính trong lớp transport. TCP (Transmission Control Protocol) đảm bảo truyền đúng, có kết nối, nhưng chậm hơn. UDP (User Datagram Protocol) không đảm bảo nhưng nhanh hơn, không kết nối. TCP sử dụng three-way handshake để thiết lập kết nối, flow control để quản lý tốc độ, congestion control để tránh quá tải. UDP không có cơ chế này. Bài học giải thích khi nào dùng TCP vs UDP.',
            'Bài 5: DNS và DHCP' => 'DNS (Domain Name System) chuyển đổi tên miền (example.com) thành IP address (93.184.216.34) để máy tính có thể kết nối. DHCP (Dynamic Host Configuration Protocol) tự động cấp phát IP, gateway, DNS server cho các thiết bị trên mạng, giảm bớt công quản trị. Bài học giải thích cách hoạt động của DNS (recursive vs iterative query), DNS cache, và DHCP lease.',
            'Bài 6: Network Security' => 'Network Security bao gồm các biện pháp để bảo vệ mạng khỏi các cuộc tấn công và truy cập trái phép. Firewalls lọc gói tin dựa trên rules. Encryption mã hóa dữ liệu để chỉ người nhận mới có thể đọc. VPN (Virtual Private Network) tạo đường hầm an toàn qua internet công cộng. Bài học cũng đề cập đến các loại tấn công phổ biến (DDoS, man-in-the-middle, phishing) và cách phòng chống.',
            'Bài 1: Vòng đời phát triển phần mềm' => 'Vòng đời phát triển phần mềm (SDLC) bao gồm các giai đoạn từ lên kế hoạch đến bảo trì. Các giai đoạn chính: Planning (xác định mục tiêu, tài nguyên), Requirements Analysis (hiểu nhu cầu khách hàng), Design (thiết kế kiến trúc), Implementation (viết code), Testing (kiểm thử), Deployment (triển khai), Maintenance (bảo trì). Phương pháp phát triển phổ biến: Waterfall, Agile, DevOps. Bài học giải thích quy trình và các bước cần thực hiện.',
            'Bài 2: Requirements Analysis' => 'Requirements Analysis là quá trình hiểu rõ nhu cầu của khách hàng về phần mềm. Nó bao gồm thu thập yêu cầu từ các stakeholder, ghi chép yêu cầu (requirements document), phân tích và xác nhận yêu cầu với khách hàng. Yêu cầu được chia thành functional (cái gì phần mềm phải làm) và non-functional (tính chất như performance, security, usability). Bài học giải thích cách viết yêu cầu rõ ràng, testable, và không mâu thuẫn.',
            'Bài 3: Design Patterns' => 'Design Patterns trong phân tích và thiết kế giúp tự động hóa quá trình thiết kế hệ thống bằng cách cung cấp các giải pháp tái sử dụng cho các vấn đề phổ biến. Các patterns về architecture: MVC, MVP, MVVM, Layered Architecture, Microservices. Bài học giải thích khi nào sử dụng pattern nào, lợi ích và nhược điểm của mỗi pattern.',
            'Bài 4: UML Diagrams' => 'UML (Unified Modeling Language) cung cấp các biểu đồ để mô tả hệ thống một cách trực quan. Các loại biểu đồ phổ biến: Use Case Diagram (mô tả tương tác user với hệ thống), Class Diagram (cấu trúc class), Sequence Diagram (thứ tự tương tác), Activity Diagram (luồng hoạt động). Bài học giải thích cú pháp UML và cách vẽ các biểu đồ.',
            'Bài 5: Database Design' => 'Database Design là quá trình thiết kế cấu trúc cơ sở dữ liệu để lưu trữ dữ liệu hiệu quả. Nó bao gồm conceptual design (ER model), logical design (chuyển ER thành bảng), physical design (chỉ định kiểu dữ liệu, index). Normalization là quá trình loại bỏ dư thừa dữ liệu bằng cách chia bảng thành bảng nhỏ hơn tuân theo normal forms (1NF, 2NF, 3NF, BCNF). Bài học giải thích các normal form.',
            'Bài 6: System Testing' => 'System Testing kiểm tra toàn bộ hệ thống tích hợp (các component hoạt động cùng nhau) để đảm bảo nó hoạt động đúng. Các loại testing: Functional testing (kiểm tra chức năng), Non-functional testing (performance, security, compatibility), Regression testing (kiểm tra lại sau khi sửa lỗi), UAT (User Acceptance Testing). Bài học giải thích kế hoạch testing, thiết kế test case, và báo cáo lỗi.',
            'Bài 1: HTML5 cơ bản' => 'HTML5 là phiên bản mới nhất của Hypertext Markup Language - markup language dùng để tạo trang web. Nó cung cấp các thẻ để định cấu trúc nội dung (headings, paragraphs, lists, links, images). HTML5 giới thiệu các thẻ semantic mới như header, nav, section, article giúp HTML có cấu trúc rõ ràng hơn. Bài học dạy cú pháp HTML5, các thuộc tính, form input, và best practices như semantic HTML, ARIA accessibility.',
            'Bài 2: CSS3 và Flexbox' => 'CSS3 (Cascading Style Sheets 3) dùng để định kiểu giao diện của trang web, kiểm soát màu sắc, font, layout. Flexbox là một cách sắp xếp các phần tử một cách linh hoạt, cho phép căn chỉnh dễ dàng theo chiều ngang và chiều dọc. Bài học dạy các thuộc tính CSS3 cơ bản, Flexbox container và item properties, responsive design, và CSS Grid. Chúng ta sẽ tạo layout đáp ứng (responsive layout) hoạt động tốt trên các kích thước màn hình khác nhau.',
            'Bài 3: JavaScript cơ bản' => 'JavaScript là ngôn ngữ lập trình cho phía client (chạy trong trình duyệt). Bài này dạy cú pháp JavaScript cơ bản: biến, kiểu dữ liệu, toán tử, hàm, object, array. Chúng ta sẽ tìm hiểu về scope, closure, callback, và promise. Bài học cũng giải thích cách sử dụng console, debugging, và best practices như strict mode.',
            'Bài 4: DOM Manipulation' => 'DOM (Document Object Model) là cách JavaScript truy cập và sửa đổi HTML của trang web. Bài học dạy cách chọn phần tử HTML bằng DOM methods (getElementById, querySelector), thay đổi nội dung (textContent, innerHTML), thay đổi attribute, thay đổi style, tạo/xóa phần tử, và xử lý sự kiện (addEventListener, onclick). Chúng ta sẽ viết các script để tạo tương tác động với người dùng.',
            'Bài 5: Backend với Node.js/Express' => 'Node.js cho phép chạy JavaScript phía server (không chỉ trên trình duyệt). Express là framework nhẹ giúp xây dựng ứng dụng web phía server dễ dàng. Bài học dạy cách cài đặt Node.js, tạo project, cơ bản npm packages. Express cho phép tạo server HTTP, định tuyến (routing), middleware, xử lý request/response. Chúng ta sẽ tạo server đơn giản phục vụ các trang tĩnh và xử lý request động.',
            'Bài 6: RESTful API' => 'RESTful API (Representational State Transfer API) là một cách tiêu chuẩn để server cung cấp dữ liệu cho client. REST sử dụng HTTP methods: GET (lấy dữ liệu), POST (tạo), PUT (cập nhật), DELETE (xóa). Bài học dạy cách thiết kế các endpoint RESTful, truyền tham số (query, path, body), kiểu dữ liệu JSON, status codes HTTP, và error handling. Chúng ta sẽ xây dựng một RESTful API hoàn chỉnh để quản lý tài nguyên.',
            'Bài 7: Database integration' => 'Lập trình Web Fullstack cần kết nối ứng dụng với cơ sở dữ liệu. Bài học dạy cách sử dụng ORM (Object Relational Mapping) như Sequelize hoặc TypeORM để tảo các câu truy vấn SQL một cách khai báo. Chúng ta sẽ tạo model, migration, seed data, và viết các hàm CRUD (Create, Read, Update, Delete) để lưu/truy xuất dữ liệu từ database.',
            'Bài 8: Deployment và DevOps' => 'Deployment là việc đưa ứng dụng từ máy phát triển lên máy chủ sản xuất để người dùng có thể sử dụng. DevOps liên quan đến automation, monitoring, logging của quá trình triển khai. Bài học dạy cách sử dụng Git cho version control, Docker để containerize ứng dụng, CI/CD pipelines để tự động test và deploy, và monitoring với các công cụ như New Relic hay ELK stack.',
            'Bài 1: Giới thiệu Android Studio' => 'Android Studio là IDE (Integrated Development Environment) chính thức để phát triển ứng dụng Android. Bài học dạy cách cài đặt Android Studio, thiết lập SDK, tạo project mới, hiểu cấu trúc dự án (app folder, res folder, AndroidManifest.xml). Chúng ta sẽ tạo emulator Android để kiểm thử ứng dụng, và tìm hiểu cách build và run ứng dụng trên thiết bị thực.',
            'Bài 2: Activity và Fragment' => 'Activity là màn hình của ứng dụng Android - một thành phần giao diện người dùng. Fragment là một phần con của Activity với giao diện riêng, cho phép tạo UI linh hoạt hơn. Bài học giải thích vòng đời của Activity (onCreate, onStart, onResume, onPause, onStop, onDestroy) và Fragment, cách tạo Activity/Fragment, Intent để chuyển Activity, và xử lý configuration changes.',
            'Bài 3: UI Components' => 'UI Components là các khối xây dựng cơ bản của giao diện: Button (nút bấm), TextView (hiển thị text), EditText (input text), ImageView (hiển thị ảnh), ListView/RecyclerView (danh sách), CheckBox (hộp kiểm), RadioButton (nút radio), ToggleButton. Bài học dạy cách sử dụng chúng trong layout XML, thiết lập tính chất, xử lý sự kiện click, và tạo giao diện hấp dẫn.',
            'Bài 4: Intent và Navigation' => 'Intent trong Android là một "ý định" làm việc gì, được sử dụng để chuyển giữa các Activity, gửi dữ liệu, hoặc gọi các dịch vụ hệ thống. Navigation là cách điều hướng trong ứng dụng giữa các màn hình. Bài học giải thích Explicit Intent (chỉ định lớp đích) vs Implicit Intent (hệ thống tìm). Chúng ta sẽ viết code để chuyển Activity, truyền dữ liệu qua Intent, và nhận kết quả.',
            'Bài 5: Data Storage' => 'Ứng dụng Android có tiếp cách lưu trữ dữ liệu trên thiết bị: SharedPreferences (lưu key-value pairs), File (đọc/ghi file), SQLite Database (CSDL). Bài học giải thích từng cách, ưu nhược điểm, và khi nào dùng cách nào. Chúng ta sẽ viết code để lưu và đọc dữ liệu.',
            'Bài 6: Network calls với REST API' => 'Ứng dụng Android thường cần lấy dữ liệu từ server qua internet. Bài học dạy cách sử dụng HTTP client như Retrofit hoặc OkHttp để gọi REST API. Chúng ta sẽ định nghĩa các service interface, thực hiện request GET/POST, xử lý response JSON, và hiển thị dữ liệu trên giao diện.',
            'Bài 7: Threading và Background Tasks' => 'Threading cho phép thực hiện nhiều tác vụ cùng lúc, giúp ứng dụng responsive và không bị đơ. Android cung cấp AsyncTask, Handler, Thread, Coroutines để quản lý background tasks. Bài học giải thích main thread vs background thread, cách sử dụng AsyncTask hoặc Coroutines để thực hiện tác vụ nặng (network, file IO) mà không chặn UI.',
            'Bài 8: Publishing ứng dụng' => 'Publishing là việc đưa ứng dụng lên Google Play Store để cho phép các người dùng khác tải về. Bài học dạy cách chuẩn bị ứng dụng cho release (tắt debug mode, test kỹ lưỡng), tạo signed APK bằng keystore, tạo tài khoản developer Google Play, điền thông tin ứng dụng (icon, mô tả, ảnh chụp), và upload APK lên store.',
        ];

        $courses = Course::all();

        foreach ($courses as $course) {
            $lessonCount = rand(5, 8);
            $titles = $lessonTitles[$course->title] ?? null;
            
            for ($i = 1; $i <= $lessonCount; $i++) {
                $type = $i % 2 == 0 ? 'text' : 'video';
                
                $lesson = new Lesson();
                $lesson->course_id = $course->id;
                
                // Build the full title with "Bài X:" prefix
                if ($titles && isset($titles[$i - 1])) {
                    $fullTitle = 'Bài ' . $i . ': ' . $titles[$i - 1];
                } else {
                    $fallbackTitles = [
                        'Giới thiệu và khái niệm cơ bản',
                        'Kiến thức nâng cao và ứng dụng',
                        'Bài tập thực hành',
                        'Dự án tổng hợp',
                        'Ôn tập và kiểm tra'
                    ];
                    $fallbackIndex = ($i - 1) % count($fallbackTitles);
                    $fullTitle = 'Bài ' . $i . ': ' . $fallbackTitles[$fallbackIndex];
                }
                
                $lesson->title = $fullTitle;
                $lesson->order = $i;
                
                if ($type === 'video') {
                    $lesson->type = 'video';
                    $lesson->video_url = $videoUrls[rand(0, count($videoUrls) - 1)];
                    $lesson->content = null;
                } else {
                    $lesson->type = 'text';
                    $lesson->video_url = null;
                    // Use predefined content or fallback to Vietnamese text
                    $lesson->content = $lessonContent[$fullTitle] ?? 'Bài học này cung cấp kiến thức cơ bản và thực hành về topic được đề cập. Hãy chú ý lắng nghe giảng viên và hoàn thành các bài tập để nắm vững kiến thức.';
                }
                
                $lesson->save();
            }

            echo "✓ Tạo {$lessonCount} bài học cho khóa: {$course->title}\n";
        }

        echo "\n✅ LessonSeeder hoàn thành!\n";
    }
}


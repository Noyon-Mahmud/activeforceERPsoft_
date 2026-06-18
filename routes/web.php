<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\HRController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\GeneratorController;
use App\Http\Controllers\MessagesController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Payment Management Routes
    Route::get('/payment', [PaymentController::class, 'index'])->name('payment');
    Route::get('/payment/salary-structure', [PaymentController::class, 'salaryStructure'])->name('payment.salary-structure');
    Route::get('/payment/salary-structure/create', [PaymentController::class, 'salaryStructure'])->name('payment.salary-structure.create');
    Route::post('/payment/salary-structure', [PaymentController::class, 'storeSalaryStructure'])->name('payment.salary-structure.store');
    Route::get('/payment/salary-structure/{salaryStructure}/edit', [PaymentController::class, 'editSalaryStructure'])->name('payment.salary-structure.edit');
    Route::put('/payment/salary-structure/{salaryStructure}', [PaymentController::class, 'updateSalaryStructure'])->name('payment.salary-structure.update');
    Route::post('/payment/calculate', [PaymentController::class, 'calculateSalary'])->name('payment.calculate');
    Route::post('/payment/{payment}/process', [PaymentController::class, 'processPayment'])->name('payment.process');
    Route::get('/payment/{payment}/edit', [PaymentController::class, 'editPayment'])->name('payment.edit');
    Route::put('/payment/{payment}', [PaymentController::class, 'updatePayment'])->name('payment.update');
    Route::delete('/payment/{payment}', [PaymentController::class, 'deletePayment'])->name('payment.delete');
    Route::post('/payment/bonus', [PaymentController::class, 'storeBonus'])->name('payment.bonus.store');
    Route::post('/payment/allowance', [PaymentController::class, 'storeAllowance'])->name('payment.allowance.store');
    Route::get('/payment/{payment}/print', [PaymentController::class, 'printSalarySlip'])->name('payment.print');
    Route::get('/payment/export/all', [PaymentController::class, 'exportAllSalary'])->name('payment.export.all');
    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
    // HR Routes
    Route::get('/hr', [HRController::class, 'index'])->name('hr');
    Route::get('/hr/employee/create', [HRController::class, 'create'])->name('hr.employee.create');
    Route::post('/hr/employee', [HRController::class, 'store'])->name('hr.employee.store');
    Route::get('/hr/employee/{employee}/edit', [HRController::class, 'edit'])->name('hr.employee.edit');
    Route::put('/hr/employee/{employee}', [HRController::class, 'update'])->name('hr.employee.update');
    Route::delete('/hr/employee/{employee}', [HRController::class, 'destroy'])->name('hr.employee.destroy');
    Route::get('/hr/employee/{employee}/profile', [HRController::class, 'profile'])->name('hr.employee.profile');
    Route::get('/hr/employee/{employee}/profile-pdf', [HRController::class, 'employeeProfilePdf'])->name('hr.employee.profile.pdf');
    Route::get('/hr/employee/{employee}/bank-details', [HRController::class, 'getBankDetails'])->name('hr.employee.bank-details');
    Route::post('/hr/employee/{employee}/document', [HRController::class, 'uploadDocument'])->name('hr.employee.document.upload');
    Route::delete('/hr/document/{document}', [HRController::class, 'deleteDocument'])->name('hr.document.delete');
    Route::get('/hr/employee/export/pdf', [HRController::class, 'exportPdf'])->name('hr.employee.export.pdf');
    // Employee Document View & Download Routes
    Route::get('/hr/document/{document}/view', [HRController::class, 'viewEmployeeDocument'])->name('hr.document.view');
    Route::get('/hr/document/{document}/download', [HRController::class, 'downloadEmployeeDocument'])->name('hr.document.download');
    
    // Attendance Routes
    Route::get('/attendance/mark', [AttendanceController::class, 'markAttendance'])->name('attendance.mark');
    Route::post('/attendance/store', [AttendanceController::class, 'storeAttendance'])->name('attendance.store');
    Route::get('/attendance/view', [AttendanceController::class, 'viewAttendance'])->name('attendance.view');
    Route::get('/attendance/employee/{employee}', [AttendanceController::class, 'employeeAttendance'])->name('attendance.employee');
    Route::get('/attendance/leave-types', [AttendanceController::class, 'leaveTypes'])->name('attendance.leave-types');
    Route::post('/attendance/leave-types', [AttendanceController::class, 'storeLeaveType'])->name('attendance.leave-types.store');
    Route::put('/attendance/leave-types/{leaveType}', [AttendanceController::class, 'updateLeaveType'])->name('attendance.leave-types.update');
    Route::delete('/attendance/leave-types/{leaveType}', [AttendanceController::class, 'destroyLeaveType'])->name('attendance.leave-types.destroy');
    
    Route::get('/hr/department', [HRController::class, 'departmentIndex'])->name('hr.department');
    Route::post('/hr/department', [HRController::class, 'storeDepartment'])->name('hr.department.store');
    Route::put('/hr/department/{department}', [HRController::class, 'updateDepartment'])->name('hr.department.update');
    Route::delete('/hr/department/{department}', [HRController::class, 'destroyDepartment'])->name('hr.department.destroy');
    Route::get('/hr/designation', [HRController::class, 'designationIndex'])->name('hr.designation');
    Route::post('/hr/designation', [HRController::class, 'storeDesignation'])->name('hr.designation.store');
    Route::put('/hr/designation/{designation}', [HRController::class, 'updateDesignation'])->name('hr.designation.update');
    Route::delete('/hr/designation/{designation}', [HRController::class, 'destroyDesignation'])->name('hr.designation.destroy');
    Route::get('/leave', [LeaveController::class, 'index'])->name('leave');
    Route::post('/leave', [LeaveController::class, 'store'])->name('leave.store');
    Route::post('/leave/add-approve', [LeaveController::class, 'storeAndApprove'])->name('leave.add-approve');
    Route::post('/leave/{application}/approve', [LeaveController::class, 'approve'])->name('leave.approve');
    Route::post('/leave/{application}/reject', [LeaveController::class, 'reject'])->name('leave.reject');
    Route::delete('/leave/{application}', [LeaveController::class, 'destroy'])->name('leave.destroy');
    Route::get('/leave/{application}/print', [LeaveController::class, 'print'])->name('leave.print');
    // Store & Inventory Routes
    Route::get('/store', [StoreController::class, 'index'])->name('store');
    Route::post('/store/product', [StoreController::class, 'storeProduct'])->name('store.product.store');
    Route::put('/store/product/{product}', [StoreController::class, 'updateProduct'])->name('store.product.update');
    Route::delete('/store/product/{product}', [StoreController::class, 'destroyProduct'])->name('store.product.destroy');
    Route::get('/store/product/{product}/image', [StoreController::class, 'productImage'])->name('store.product.image');
    Route::post('/store/stock/adjust', [StoreController::class, 'adjustStock'])->name('store.stock.adjust');
    // Product Categories Routes
    Route::post('/store/product-category', [StoreController::class, 'storeProductCategory'])->name('store.product-category.store');
    Route::put('/store/product-category/{category}', [StoreController::class, 'updateProductCategory'])->name('store.product-category.update');
    Route::delete('/store/product-category/{category}', [StoreController::class, 'destroyProductCategory'])->name('store.product-category.destroy');
    // Product Sizes Routes
    Route::post('/store/product-size', [StoreController::class, 'storeProductSize'])->name('store.product-size.store');
    Route::put('/store/product-size/{size}', [StoreController::class, 'updateProductSize'])->name('store.product-size.update');
    Route::delete('/store/product-size/{size}', [StoreController::class, 'destroyProductSize'])->name('store.product-size.destroy');
    // Product Colors Routes
    Route::post('/store/product-color', [StoreController::class, 'storeProductColor'])->name('store.product-color.store');
    Route::put('/store/product-color/{color}', [StoreController::class, 'updateProductColor'])->name('store.product-color.update');
    Route::delete('/store/product-color/{color}', [StoreController::class, 'destroyProductColor'])->name('store.product-color.destroy');
    // Old Category Management (Backward Compatibility)
    Route::post('/store/category/delete', [StoreController::class, 'deleteCategory'])->name('store.category.delete');
    Route::get('/store/purchases', [StoreController::class, 'purchases'])->name('store.purchases');
    Route::post('/store/purchase', [StoreController::class, 'storePurchase'])->name('store.purchase.store');
    Route::delete('/store/purchase/{purchase}', [StoreController::class, 'destroyPurchase'])->name('store.purchase.destroy');
    Route::get('/store/invoices', [StoreController::class, 'invoices'])->name('store.invoices');
    Route::get('/store/invoice/create', [StoreController::class, 'createInvoice'])->name('store.invoice.create');
    Route::post('/store/invoice', [StoreController::class, 'storeInvoice'])->name('store.invoice.store');
    Route::get('/store/invoice/{invoice}', [StoreController::class, 'showInvoice'])->name('store.invoice.show');
    Route::get('/store/invoice/{invoice}/print', [StoreController::class, 'printInvoice'])->name('store.invoice.print');
    Route::delete('/store/invoice/{invoice}', [StoreController::class, 'destroyInvoice'])->name('store.invoice.destroy');
    // Sales Routes
    Route::get('/sales', [SalesController::class, 'index'])->name('sales');
    Route::get('/sales/create', [SalesController::class, 'create'])->name('sales.create');
    Route::post('/sales', [SalesController::class, 'store'])->name('sales.store');
    Route::get('/sales/{invoice}', [SalesController::class, 'show'])->name('sales.show');
    Route::get('/sales/{invoice}/edit', [SalesController::class, 'edit'])->name('sales.edit');
    Route::put('/sales/{invoice}', [SalesController::class, 'update'])->name('sales.update');
    Route::get('/sales/{invoice}/print', [SalesController::class, 'print'])->name('sales.print');
    Route::delete('/sales/{invoice}', [SalesController::class, 'destroy'])->name('sales.destroy');
    Route::get('/sales/export/pdf', [SalesController::class, 'exportPdf'])->name('sales.export.pdf');
    Route::get('/sales/export/today', [SalesController::class, 'exportTodayPdf'])->name('sales.export.today');
    Route::get('/sales/export/monthly', [SalesController::class, 'exportMonthlyPdf'])->name('sales.export.monthly');
    Route::get('/sales/export/total', [SalesController::class, 'exportTotalPdf'])->name('sales.export.total');
    // Notice Routes
    Route::resource('notices', NoticeController::class);
    Route::get('/accounts', [DashboardController::class, 'accounts'])->name('accounts');
    Route::get('/accounts/list', [DashboardController::class, 'accountsList'])->name('accounts.list');
    Route::get('/accounts/export/pdf', [DashboardController::class, 'accountsExportPdf'])->name('accounts.export.pdf');
    // Income Routes
    Route::get('/income', [IncomeController::class, 'index'])->name('income');
    Route::get('/income/category/{categoryName}', [IncomeController::class, 'categoryIncomes'])->name('income.category.list');
    Route::post('/income', [IncomeController::class, 'store'])->name('income.store');
    Route::post('/income/category', [IncomeController::class, 'storeCategory'])->name('income.category.store');
    Route::put('/income/category/{category}', [IncomeController::class, 'updateCategory'])->name('income.category.update');
    Route::delete('/income/category/{id}', [IncomeController::class, 'deleteCategory'])->name('income.category.destroy');
    Route::get('/income/list', [IncomeController::class, 'list'])->name('income.list');
    Route::get('/income/list/page', [IncomeController::class, 'listPage'])->name('income.list.page');
    Route::get('/income/{income}', [IncomeController::class, 'show'])->name('income.show');
    Route::put('/income/{income}', [IncomeController::class, 'update'])->name('income.update');
    Route::delete('/income/{income}', [IncomeController::class, 'destroy'])->name('income.destroy');
    Route::get('/income/{income}/pdf', [IncomeController::class, 'exportPdf'])->name('income.pdf');
    Route::get('/income/category/{categoryName}/pdf', [IncomeController::class, 'exportCategoryPdf'])->name('income.category.pdf');
    // Expense Routes
    Route::get('/expense', [ExpenseController::class, 'index'])->name('expense');
    Route::get('/expense/category/{categoryName}', [ExpenseController::class, 'categoryExpenses'])->name('expense.category.list');
    Route::post('/expense', [ExpenseController::class, 'store'])->name('expense.store');
    Route::post('/expense/category', [ExpenseController::class, 'storeCategory'])->name('expense.category.store');
    Route::put('/expense/category/{category}', [ExpenseController::class, 'updateCategory'])->name('expense.category.update');
    Route::delete('/expense/category/{id}', [ExpenseController::class, 'deleteCategory'])->name('expense.category.destroy');
    Route::get('/expense/list', [ExpenseController::class, 'list'])->name('expense.list');
    Route::get('/expense/{expense}', [ExpenseController::class, 'show'])->name('expense.show');
    Route::put('/expense/{expense}', [ExpenseController::class, 'update'])->name('expense.update');
    Route::delete('/expense/{expense}', [ExpenseController::class, 'destroy'])->name('expense.destroy');
    Route::get('/expense/{expense}/pdf', [ExpenseController::class, 'exportPdf'])->name('expense.pdf');
    Route::get('/expense/category/{categoryName}/pdf', [ExpenseController::class, 'exportCategoryPdf'])->name('expense.category.pdf');
    Route::get('/role', [RoleController::class, 'index'])->name('role');
    Route::post('/role', [RoleController::class, 'store'])->name('role.store');
    Route::put('/role/{role}', [RoleController::class, 'update'])->name('role.update');
    Route::delete('/role/{role}', [RoleController::class, 'destroy'])->name('role.destroy');
    // User Management Routes
    Route::get('/role/user', [RoleController::class, 'userList'])->name('role.user.index');
    Route::post('/role/user', [RoleController::class, 'storeUser'])->name('role.user.store');
    Route::put('/role/user/{user}', [RoleController::class, 'updateUser'])->name('role.user.update');
    Route::delete('/role/user/{user}', [RoleController::class, 'destroyUser'])->name('role.user.destroy');
    // Generator Routes
    Route::get('/generator/visiting-card', [GeneratorController::class, 'visitingCard'])->name('generator.visiting-card');
    Route::get('/generator/visiting-card/create', [GeneratorController::class, 'createVisitingCard'])->name('generator.visiting-card.create');
    Route::post('/generator/visiting-card/save', [GeneratorController::class, 'saveVisitingCard'])->name('generator.visiting-card.save');
    Route::get('/generator/visiting-card/list', [GeneratorController::class, 'listVisitingCards'])->name('generator.visiting-card.list');
    Route::get('/generator/visiting-card/{visitingCard}/print', [GeneratorController::class, 'printVisitingCard'])->name('generator.visiting-card.print');
    Route::get('/generator/visiting-card/{visitingCard}', [GeneratorController::class, 'showVisitingCard'])->name('generator.visiting-card.show');
    Route::put('/generator/visiting-card/{visitingCard}', [GeneratorController::class, 'updateVisitingCard'])->name('generator.visiting-card.update');
    Route::delete('/generator/visiting-card/{visitingCard}', [GeneratorController::class, 'deleteVisitingCard'])->name('generator.visiting-card.delete');
    Route::get('/generator/id-card', [GeneratorController::class, 'idCard'])->name('generator.id-card');
    Route::get('/generator/id-card/create', [GeneratorController::class, 'createIdCard'])->name('generator.id-card.create');
    Route::get('/generator/id-card/{employee}/preview', [GeneratorController::class, 'previewIdCard'])->name('generator.id-card.preview');
    Route::get('/generator/notebook', [GeneratorController::class, 'notebook'])->name('generator.notebook');
    Route::get('/generator/notebook/create', [GeneratorController::class, 'createNotebook'])->name('generator.notebook.create');
    Route::post('/generator/notebook/save', [GeneratorController::class, 'saveNotebook'])->name('generator.notebook.save');
    Route::put('/generator/notebook/{notebook}', [GeneratorController::class, 'updateNotebook'])->name('generator.notebook.update');
    Route::post('/generator/notebook/print', [GeneratorController::class, 'printNotebook'])->name('generator.notebook.print');
    Route::get('/generator/notebook/list', [GeneratorController::class, 'listNotebooks'])->name('generator.notebook.list');
    Route::get('/generator/notebook/{notebook}', [GeneratorController::class, 'showNotebook'])->name('generator.notebook.show');
    Route::delete('/generator/notebook/{notebook}', [GeneratorController::class, 'deleteNotebook'])->name('generator.notebook.delete');
    Route::get('/generator/bill', [GeneratorController::class, 'bill'])->name('generator.bill');
    Route::get('/generator/bill/create', [GeneratorController::class, 'createBill'])->name('generator.bill.create');
    Route::post('/generator/bill/save', [GeneratorController::class, 'saveBill'])->name('generator.bill.save');
    Route::get('/generator/bill/list', [GeneratorController::class, 'listBills'])->name('generator.bill.list');
    Route::get('/generator/bill/{bill}', [GeneratorController::class, 'showBill'])->name('generator.bill.show');
    Route::get('/generator/bill/{bill}/edit', [GeneratorController::class, 'editBill'])->name('generator.bill.edit');
    Route::get('/generator/bill/{bill}/print', [GeneratorController::class, 'printBill'])->name('generator.bill.print');
    Route::put('/generator/bill/{bill}', [GeneratorController::class, 'updateBill'])->name('generator.bill.update');
    Route::delete('/generator/bill/{bill}', [GeneratorController::class, 'deleteBill'])->name('generator.bill.delete');
    // Generator current balance
    Route::get('/generator/current-balance', [GeneratorController::class, 'currentBalance'])->name('generator.current-balance');
    Route::post('/generator/current-balance', [GeneratorController::class, 'updateCurrentBalance'])->name('generator.current-balance.update');
    Route::delete('/generator/current-balance/{entry}', [GeneratorController::class, 'destroyCurrentBalanceEntry'])->name('generator.current-balance.destroy');
    Route::get('/generator/current-balance/{entry}/pdf', [GeneratorController::class, 'currentBalanceEntryPdf'])->name('generator.current-balance.pdf');
    Route::get('/generator/current-balance/pdf-all', [GeneratorController::class, 'currentBalanceAllPdf'])->name('generator.current-balance.pdf-all');
    // Invoice routes disabled
    // Route::get('/generator/invoice', [GeneratorController::class, 'invoice'])->name('generator.invoice');
    // Route::get('/generator/invoice/create', [GeneratorController::class, 'createInvoice'])->name('generator.invoice.create');
    // Route::post('/generator/invoice/save', [GeneratorController::class, 'saveInvoice'])->name('generator.invoice.save');
    // Route::get('/generator/invoice/list', [GeneratorController::class, 'listInvoices'])->name('generator.invoice.list');
    // Route::get('/generator/invoice/{invoiceGenerator}', [GeneratorController::class, 'showInvoice'])->name('generator.invoice.show');
    // Route::get('/generator/invoice/{invoiceGenerator}/edit', [GeneratorController::class, 'editInvoice'])->name('generator.invoice.edit');
    // Route::get('/generator/invoice/{invoiceGenerator}/print', [GeneratorController::class, 'printInvoice'])->name('generator.invoice.print');
    // Route::put('/generator/invoice/{invoiceGenerator}', [GeneratorController::class, 'updateInvoice'])->name('generator.invoice.update');
    // Route::delete('/generator/invoice/{invoiceGenerator}', [GeneratorController::class, 'deleteInvoice'])->name('generator.invoice.delete');
    Route::get('/generator/leave-applications', [GeneratorController::class, 'getLeaveApplications'])->name('generator.leave-applications');
    Route::get('/generator/leave-application/{id}', [GeneratorController::class, 'getLeaveApplication'])->name('generator.leave-application');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    // Messages Routes
    Route::get('/messages', [MessagesController::class, 'index'])->name('messages');
    Route::get('/messages/unread-count', [MessagesController::class, 'unreadCount'])->name('messages.unread-count');
    Route::get('/messages/{message}', [MessagesController::class, 'show'])->name('messages.show');
    Route::post('/messages', [MessagesController::class, 'store'])->name('messages.store');
    Route::post('/messages/{message}/reply', [MessagesController::class, 'reply'])->name('messages.reply');
    Route::post('/messages/{message}/mark-as-read', [MessagesController::class, 'markAsRead'])->name('messages.mark-as-read');
    Route::delete('/messages/{message}', [MessagesController::class, 'destroy'])->name('messages.destroy');
});

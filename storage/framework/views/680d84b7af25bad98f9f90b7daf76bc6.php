<?php $__env->startSection('title', 'Loan Affordability Calculator'); ?>

<?php $__env->startSection('content'); ?>


<div id="analysis-overlay" style="display:none; position:fixed; inset:0; z-index:9999; background:#000; flex-direction:column; align-items:center; justify-content:center;">
    <div style="max-width:480px; width:90%; text-align:center; padding:2rem;">

        
        <div style="position:relative; width:96px; height:96px; margin:0 auto 2rem;">
            <svg viewBox="0 0 96 96" style="width:96px;height:96px;animation:spin 1.8s linear infinite;">
                <circle cx="48" cy="48" r="40" fill="none" stroke="rgba(126,217,87,0.15)" stroke-width="6"/>
                <circle cx="48" cy="48" r="40" fill="none" stroke="#7ed957" stroke-width="6"
                    stroke-linecap="round"
                    stroke-dasharray="80 172"
                    style="transform-origin:center;"/>
            </svg>
            <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" stroke-width="1.5" stroke="#7ed957" fill="none">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <rect x="4" y="3" width="16" height="18" rx="2"/>
                    <rect x="8" y="7" width="8" height="3" rx="1"/>
                    <line x1="8" y1="14" x2="8" y2="14.01"/>
                    <line x1="12" y1="14" x2="12" y2="14.01"/>
                    <line x1="16" y1="14" x2="16" y2="14.01"/>
                </svg>
            </div>
        </div>

        
        <div id="overlay-step" style="font-size:0.7rem;letter-spacing:0.15em;text-transform:uppercase;color:#7ed957;font-weight:600;margin-bottom:0.75rem;">
            Initialising Analysis
        </div>

        
        <div id="overlay-message" style="font-size:1.35rem;font-weight:700;color:#fff;line-height:1.4;min-height:4rem;transition:opacity 0.4s;">
            Pulling your business data…
        </div>

        
        <div id="overlay-sub" style="font-size:0.875rem;color:rgba(255,255,255,0.45);margin-top:0.75rem;min-height:2.5rem;transition:opacity 0.4s;">
            Connecting to your sales records
        </div>

        
        <div style="margin-top:2.5rem;background:rgba(126,217,87,0.12);border-radius:99px;height:4px;overflow:hidden;">
            <div id="overlay-progress" style="height:100%;background:linear-gradient(90deg,#7ed957,#a8f075);border-radius:99px;width:0%;transition:width 0.6s ease;"></div>
        </div>

        <div style="margin-top:1rem;font-size:0.75rem;color:rgba(255,255,255,0.25);letter-spacing:0.05em;">
            Powered by StoqFlow Intelligence
        </div>
    </div>
</div>

<style>
@keyframes spin { to { transform: rotate(360deg); } }
</style>


<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Finance</div>
                <h2 class="page-title">Loan Affordability Calculator</h2>
                <p class="text-muted mt-1 mb-0">Find out if a loan fits your business before you commit to it.</p>
            </div>
            <div class="col-auto ms-auto">
                <a href="<?php echo e(route('liabilities.index')); ?>" class="btn btn-outline-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="5" y1="12" x2="19" y2="12"/><line x1="5" y1="12" x2="11" y2="18"/><line x1="5" y1="12" x2="11" y2="6"/>
                    </svg>
                    Back to Liabilities
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        
        <div class="alert alert-info mb-4">
            <div class="d-flex">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12.01" y2="8"/><polyline points="11 12 12 12 12 16 13 16"/>
                </svg>
                <div>
                    StoqFlow analyses your <strong>actual revenue, expenses, and existing debt</strong> to give you a personalised affordability verdict — not a generic estimate.
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-7">

                
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Enter Loan Details</h3>
                    </div>
                    <div class="card-body">
                        <form id="loan-form" action="<?php echo e(route('calculate.loan')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label required">Loan Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><?php echo e(auth()->user()->account->currency); ?></span>
                                        <input type="number" name="amount" class="form-control <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            placeholder="e.g., 50000" min="1" step="0.01"
                                            value="<?php echo e(old('amount')); ?>" required>
                                        <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="form-hint">The total amount you plan to borrow</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label required">Annual Interest Rate</label>
                                    <div class="input-group">
                                        <input type="number" name="interest_rate" class="form-control <?php $__errorArgs = ['interest_rate'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            placeholder="e.g., 12" min="0" step="0.01"
                                            value="<?php echo e(old('interest_rate')); ?>" required>
                                        <span class="input-group-text">%</span>
                                        <?php $__errorArgs = ['interest_rate'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="form-hint">Yearly interest rate offered by the lender</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label required">Loan Term</label>
                                    <div class="input-group">
                                        <input type="number" name="term" class="form-control <?php $__errorArgs = ['term'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            placeholder="e.g., 3" min="1" step="1"
                                            value="<?php echo e(old('term')); ?>" required>
                                        <span class="input-group-text">Years</span>
                                        <?php $__errorArgs = ['term'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="form-hint">Number of years to repay the loan</div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" id="calc-btn" class="btn btn-primary btn-lg w-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="4" y="3" width="16" height="18" rx="2"/><rect x="8" y="7" width="8" height="3" rx="1"/><line x1="8" y1="14" x2="8" y2="14.01"/><line x1="12" y1="14" x2="12" y2="14.01"/><line x1="16" y1="14" x2="16" y2="14.01"/>
                                    </svg>
                                    Analyse Affordability
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
            <div class="col-lg-5">

                
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <span class="avatar avatar-sm bg-primary-lt me-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2l4 -4"/>
                                </svg>
                            </span>
                            <div class="fw-bold">Your Cash Flow Is The Real Judge</div>
                        </div>
                        <p class="text-muted small mb-0">StoqFlow compares the loan's monthly payment against your actual business cash flow — what's left after your real expenses — not just your revenue figure.</p>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <span class="avatar avatar-sm bg-warning-lt me-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-warning" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                </svg>
                            </span>
                            <div class="fw-bold">Shorter Term = Less Total Interest</div>
                        </div>
                        <p class="text-muted small mb-0">A shorter loan term means higher monthly payments but significantly less interest paid overall. If cash flow allows, opt for the shorter term.</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <span class="avatar avatar-sm bg-danger-lt me-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-danger" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v4"/><path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/><path d="M12 16h.01"/>
                                </svg>
                            </span>
                            <div class="fw-bold">Watch for Hidden Fees</div>
                        </div>
                        <p class="text-muted small mb-0">Always ask your lender about processing fees, early repayment penalties, and insurance requirements. These can significantly increase the real cost of your loan.</p>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>


<script>
(function () {

    var steps = [
        {
            pct: 8,
            step: 'Step 1 of 6 — Data Retrieval',
            msg: 'Pulling your business data…',
            sub: 'Connecting to your live sales records'
        },
        {
            pct: 22,
            step: 'Step 2 of 6 — Revenue Analysis',
            msg: 'Calculating your average monthly revenue…',
            sub: 'Scanning the last 3 months of sales transactions'
        },
        {
            pct: 38,
            step: 'Step 3 of 6 — Expense Mapping',
            msg: 'Mapping your operating expenses…',
            sub: 'Identifying fixed costs, variable costs, and existing obligations'
        },
        {
            pct: 54,
            step: 'Step 4 of 6 — Cash Flow Modelling',
            msg: 'Modelling your true monthly cash flow…',
            sub: 'Subtracting existing debt commitments from available funds'
        },
        {
            pct: 70,
            step: 'Step 5 of 6 — Loan Stress Test',
            msg: 'Running a stress test on your finances…',
            sub: 'Simulating best-case, expected, and worst-case scenarios'
        },
        {
            pct: 87,
            step: 'Step 6 of 6 — Verdict Preparation',
            msg: 'Preparing your personalised verdict…',
            sub: 'Weighing all factors against your specific business profile'
        },
        {
            pct: 97,
            step: 'Finalising',
            msg: 'Almost there…',
            sub: 'Compiling your full affordability report'
        }
    ];

    var overlay   = document.getElementById('analysis-overlay');
    var elStep    = document.getElementById('overlay-step');
    var elMsg     = document.getElementById('overlay-message');
    var elSub     = document.getElementById('overlay-sub');
    var elProg    = document.getElementById('overlay-progress');
    var form      = document.getElementById('loan-form');

    // Durations between steps (ms) — slow enough to feel real
    var delays = [900, 1400, 1500, 1600, 1500, 1400, 900];

    function runStep(i) {
        if (i >= steps.length) return;
        var s = steps[i];

        // Fade out text, swap, fade in
        elMsg.style.opacity = '0';
        elSub.style.opacity = '0';

        setTimeout(function () {
            elStep.textContent = s.step;
            elMsg.textContent  = s.msg;
            elSub.textContent  = s.sub;
            elProg.style.width = s.pct + '%';
            elMsg.style.opacity = '1';
            elSub.style.opacity = '1';
        }, 250);

        setTimeout(function () { runStep(i + 1); }, delays[i]);
    }

    form.addEventListener('submit', function (e) {
        // Basic HTML5 validation first
        if (!form.checkValidity()) return;

        e.preventDefault(); // hold the actual submit

        // Show overlay
        overlay.style.display = 'flex';
        document.body.style.overflow = 'hidden';

        // Start the step sequence
        runStep(0);

        // After all steps finish (~9.2 s), actually submit
        var totalDelay = delays.reduce(function (a, b) { return a + b; }, 0) + 600;
        setTimeout(function () {
            elMsg.textContent  = 'Submitting your analysis…';
            elSub.textContent  = 'You will be redirected in a moment';
            elProg.style.width = '100%';
            setTimeout(function () { form.submit(); }, 600);
        }, totalDelay);
    });

})();
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\liabilities\calculator.blade.php ENDPATH**/ ?>
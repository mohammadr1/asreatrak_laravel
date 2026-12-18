<?php

namespace App\Filament\Resources\NewsResource\Tables;

use Filament\Tables\Table;
use App\Enums\NewsStatus;
use Filament\Tables;
use Filament\Notifications\Notification;
use Filament\Forms;
use Morilog\Jalali\Jalalian;
use Illuminate\Support\HtmlString;

class NewsTable
{
    public static function make(Table $table): Table
    {
        return $table
            ->columns([

                // Tables\Columns\TextColumn::make('id')
                //     ->sortable(),
                // Tables\Columns\TextColumn::make('news_code')
                //     ->label('کد خبر')
                //     ->searchable()
                //     ->sortable(),

                // کد خبر با زاویه ۴۵ درجه
                Tables\Columns\TextColumn::make('news_code')
                    ->label('کد خبر')
                    ->searchable()
                    ->sortable()
                    ->alignCenter()
                    ->formatStateUsing(fn ($state) => new HtmlString(
                        '<span style="
                            display:inline-block;
                            // transform:rotate(90deg);
                            white-space:nowrap;
                            font-weight:700;
                            padding:2px;
                            font-size:11px;
                        ">' . e($state) . '</span>'
                    ))
                    ->width('90px'),


                // تصویر شاخص
                Tables\Columns\ImageColumn::make('featured_image')
                    ->label('تصویر')
                    ->getStateUsing(function ($record){
                        $path = $record->featuredMedia?->variantUrl(
                            $record->featured_media_variant ?: 'watermarked'
                        )
                        ?: $record->featuredMedia?->variantUrl('cropped')
                        ?: $record->featuredMedia?->variantUrl('original');
                        return $path ? url($path) : null;
                    })
                    ->width('65px')
                    ->height('65px')
                    ->extraImgAttributes([
                        'style' => 'width:55px;height:55px;object-fit:cover;border-radius:6px;',
                    ]),

                    
                // عنوان خبر
                Tables\Columns\TextColumn::make('title')
                    ->label('عنوان')
                    ->searchable()
                    ->limit(45)
                    ->wrap()
                    ->tooltip(fn ($record) => $record->title)
                    ->width('260px'),

                
                // لینک کوتاه
                Tables\Columns\TextColumn::make('short_url')
                    ->label('لینک کوتاه')
                    ->icon('heroicon-m-link')
                    ->url(fn ($record) => $record->short_url, shouldOpenInNewTab: true)
                    ->copyable()
                    ->copyMessage('لینک کوتاه کپی شد')
                    ->limit(35)
                    ->tooltip(fn ($record) => $record->short_url)
                    ->toggleable(isToggledHiddenByDefault: true),


                
                // قالب خبر
                Tables\Columns\TextColumn::make('post_type')
                    ->label('قالب خبر')
                    ->badge()
                    ->formatStateUsing(fn ($state) =>
                        $state === 'video' ? 'ویدیویی' : 'متنی'
                    )
                    ->color(fn ($state) =>
                        $state === 'video' ? 'primary' : 'gray'
                    )
                    ->toggleable(isToggledHiddenByDefault: true),

                
                // دسته‌ها
                Tables\Columns\TextColumn::make('categories.name')
                    ->label('دسته‌ها')
                    ->badge()
                    ->separator(',')
                    ->searchable()
                    ->wrap(),

                
                // خبرنگار
                Tables\Columns\TextColumn::make('reporter.name')
                    ->label('خبرنگار')
                    ->searchable(['first_name', 'last_name'])
                    ->limit(25)
                    ->wrap(),

                
                // وضعیت
                Tables\Columns\TextColumn::make('status')
                    ->label('وضعیت')
                    ->badge()
                    ->formatStateUsing(fn (NewsStatus $state) => match ($state) {
                        NewsStatus::Draft => 'پیش‌نویس',
                        NewsStatus::Pending => 'در انتظار بررسی',
                        NewsStatus::Approved => 'تأیید شده',
                        NewsStatus::Rejected => 'رد شده',
                        NewsStatus::Published => 'منتشر شده',
                        NewsStatus::Scheduled => 'زمان‌بندی شده',
                    })
                    ->color(fn (NewsStatus $state) => match ($state) {
                        NewsStatus::Draft => 'gray',
                        NewsStatus::Pending => 'warning',
                        NewsStatus::Approved => 'success',
                        NewsStatus::Rejected => 'danger',
                        NewsStatus::Published => 'success',
                        NewsStatus::Scheduled => 'info',
                    }),

                
                // تعداد بازدید
                Tables\Columns\TextColumn::make('views_count')
                    ->label('بازدید')
                    ->sortable()
                    ->numeric(),

                            
                // تاریخ ثبت خبر
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ثبت خبر')
                    ->formatStateUsing(fn ($state) =>
                        $state
                            ? Jalalian::fromDateTime($state)->format('Y/m/d H:i')
                            : '-'
                    )
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // زمان انتشار
                Tables\Columns\TextColumn::make('published_at')
                    ->label('زمان انتشار')
                    ->formatStateUsing(fn ($state) =>
                        $state
                            ? Jalalian::fromDateTime($state)->format('Y/m/d H:i')
                            : '-'
                    )
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),


            ])

            ->defaultSort('created_at', 'desc')
            ->filters(NewsFilters::make(), layout: Tables\Enums\FiltersLayout::AboveContentCollapsible)
            ->filtersTriggerAction(fn (Tables\Actions\Action $action) => $action
                ->label('باز و بسته کردن فیلترها')->button()
                ->extraAttributes([
                    'class' => 'news-section-toggle',
                    'x-bind:aria-expanded' => 'areFiltersOpen.toString()',
                ]))
            ->filtersFormColumns(['default' => 1, 'md' => 2, 'xl' => 3])
            ->deferFilters()
            ->filtersApplyAction(fn (Tables\Actions\Action $action) => $action
                ->label('اعمال فیلترها')->icon('heroicon-o-funnel')->button())

            ->actions([

            Tables\Actions\ActionGroup::make([
                Tables\Actions\EditAction::make()
                    ->label('ویرایش')
                    ->icon('heroicon-o-pencil-square')
                    ->visible(fn ($record) => $record->canBeEditedBy(auth()->user())),

                Tables\Actions\DeleteAction::make()
                    ->label('حذف')
                    ->visible(fn ($record) => $record->canBeEditedBy(auth()->user())),

            
                Tables\Actions\Action::make('submit')
                    ->label('ارسال برای بررسی')
                    ->color('warning')

                    ->requiresConfirmation()
                    ->icon('heroicon-o-paper-airplane')
                    ->action(function ($record) {

                        $record->transitionTo(
                            NewsStatus::Pending,
                            auth()->user(),
                            [
                                'rejection_reason' => null,
                            ]
                        );
                        Notification::make()
                            ->title('خبر برای بررسی ارسال شد.')
                            ->success()
                            ->send();
                    })

                    ->visible(fn($record)=> 
                        auth()->check()
                        &&
                        in_array(
                            $record->status,
                            [
                                NewsStatus::Draft,
                                NewsStatus::Rejected,
                            ],
                            true
                        )
                        &&
                        auth()->user()->hasRole('Reporter')
                    ),


                Tables\Actions\Action::make('approve')

                    ->label('تایید خبر')

                    ->color('success')
                    ->icon('heroicon-o-check-circle')
                    ->action(function($record){

                    $record->transitionTo(
                        NewsStatus::Approved,
                        auth()->user(),
                        [
                            'approved_by' => auth()->id(),
                            'approved_at' => now(),
                            'rejection_reason' => null,
                        ]
                    );
                    Notification::make()
                        ->title('خبر با موفقیت تأیید شد.')
                        ->success()
                        ->send();

                        // $record->update([

                        //     'status'=>NewsStatus::Approved,

                        //     'approved_by'=>auth()->id(),

                        //     'approved_at'=>now(),

                        // ]);

                    })

                    ->visible(fn($record)=>

                        auth()->check()
                        &&
                        $record->status === NewsStatus::Pending
                        &&
                        auth()->user()->can('news.approve')

                    ),


                Tables\Actions\Action::make('reject')
                    ->label('رد خبر')
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')

                    ->form([

                        Forms\Components\Textarea::make('rejection_reason')
                            ->label('دلیل رد خبر')
                            ->required()
                            ->rows(5)
                            ->placeholder('دلیل رد خبر را برای خبرنگار بنویسید...'),

                    ])

                    ->action(function ($record, array $data) {

                        $record->transitionTo(
                            NewsStatus::Rejected,
                            auth()->user(),
                            [
                                'rejection_reason' => $data['rejection_reason'],
                            ]
                        );

                        Notification::make()
                            ->title('خبر رد شد.')
                            ->success()
                            ->send();

                    })

                    ->visible(fn ($record) =>

                        auth()->check()

                        &&

                        auth()->user()->can('news.approve')

                        &&

                        $record->status === NewsStatus::Pending

                    ),


                    
                Tables\Actions\Action::make('publish')

                    ->label('انتشار')
                    ->icon('heroicon-o-globe-alt')
                    ->action(function($record){


                        $record->transitionTo(
                            NewsStatus::Published,
                            auth()->user(),
                            [
                                'published_at' => now(),
                            ]
                        );
                        Notification::make()
                            ->title('خبر منتشر شد.')
                            ->success()
                            ->send();

                        // $record->update([

                        //     'status'=>NewsStatus::Published,

                        //     'published_at'=>now(),

                        // ]);

                    })

                    ->visible(fn($record)=>

                    auth()->check()
                    &&
                    $record->status === NewsStatus::Approved

                    &&

                    auth()->user()->can('news.publish')

                    ),


                    Tables\Actions\Action::make('schedule')

                        ->label('زمان‌بندی انتشار')

                        ->icon('heroicon-o-clock')

                        ->color('warning')

                        ->form([

                        Forms\Components\DateTimePicker::make('published_at')
                            ->label('زمان انتشار')
                            ->seconds(false)
                            ->minDate(now())
                            ->required(),


                        
     
        ])

        ->action(function ($record, array $data) {

            $record->transitionTo(
                NewsStatus::Scheduled,
                auth()->user(),
                [
                    'published_at' => $data['published_at'],
                ]
            );

            Notification::make()
                ->title('خبر زمان‌بندی شد.')
                ->success()
                ->send();

        })

        ->visible(fn ($record) =>

            auth()->check()

            &&

            $record->status === NewsStatus::Approved

            &&

            auth()->user()->can('news.publish')

        ),


        Tables\Actions\Action::make('publish_now')
                            ->label('انتشار فوری')
                            ->icon('heroicon-o-bolt')
                            ->color('success')

                            ->action(function ($record) {

                                // $record->update([
                                //     'status' => NewsStatus::Published,
                                //     'published_at' => now(),
                                // ]);
                                $record->transitionTo(
                                    NewsStatus::Published,
                                    auth()->user(),
                                    [
                                        'published_at' => now(),
                                    ]
                                );
                                
                                Notification::make()
                                    ->title('خبر منتشر شد.')
                                    ->success()
                                    ->send();
                            })

                            ->visible(fn ($record) =>
                                auth()->check()
                                &&
                                $record->status === NewsStatus::Scheduled
                                &&
                                auth()->user()->can('news.publish')
                            ),
       ])
            ->label('عملیات')
            ->icon('heroicon-m-ellipsis-vertical')
            ->color('gray')
            ->button(),

                    
            ]);
    }
}
